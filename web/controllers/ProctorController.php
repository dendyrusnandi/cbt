<?php

class ProctorController
{
    private const VIOLATION_EVENTS = [
        'tab_switch',
        'window_blur',
        'exit_fullscreen',
        'multi_tab',
        'copy_attempt',
        'paste_attempt',
        'context_menu',
        'devtools_shortcut',
    ];

    /**
     * Check if exam schedule currently allows student access.
     * Returns ['allowed' => bool, 'status' => 'open'|'not_started'|'closed', 'message' => string]
     */
    public static function checkSchedule(Ujian $ujian, ?WaktuUjian $waktuUjian = null): array
    {
        // If student already finished, always allow viewing result page
        if ($waktuUjian && $waktuUjian->selesai !== null) {
            return ['allowed' => true, 'status' => 'finished', 'message' => ''];
        }

        $now = time();
        $mulai = !empty($ujian->waktu_mulai) ? strtotime((string) $ujian->waktu_mulai) : null;
        $selesai = !empty($ujian->waktu_selesai) ? strtotime((string) $ujian->waktu_selesai) : null;

        if ($mulai !== null && $now < $mulai) {
            return [
                'allowed' => false,
                'status' => 'not_started',
                'message' => 'Ujian belum dibuka. Jadwal mulai: ' . date('d M Y H:i', $mulai) . ' WIB.',
            ];
        }

        if ($selesai !== null && $now > $selesai) {
            // Allow if student already started and still has personal remaining time? No, closing time closes the exam.
            return [
                'allowed' => false,
                'status' => 'closed',
                'message' => 'Jadwal ujian sudah ditutup pada ' . date('d M Y H:i', $selesai) . ' WIB.',
            ];
        }

        return ['allowed' => true, 'status' => 'open', 'message' => ''];
    }

    // ==================== SISWA ENDPOINTS ====================

    public function log_event(Request $request)
    {
        $siswaId = (int) session()->get('id');
        $kode = trim((string) $request->input('kode', ''));
        $eventType = trim((string) $request->input('event_type', 'activity'));
        $detail = mb_substr(trim((string) $request->input('detail', '')), 0, 250);

        if ($siswaId <= 0 || $kode === '') {
            return json_response(['status' => 'error', 'message' => 'Invalid parameters'], 400);
        }

        $ujian = Ujian::firstWhere('kode', $kode);
        $waktu = WaktuUjian::where('kode', $kode)->where('siswa_id', $siswaId)->first();
        if (!$ujian || !$waktu) {
            return json_response(['status' => 'error', 'message' => 'Exam not found'], 404);
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $nowSql = date('Y-m-d H:i:s');

        Database::insert('proctor_logs', [
            'kode' => $kode,
            'siswa_id' => $siswaId,
            'event_type' => $eventType,
            'detail' => $detail,
            'ip_address' => $ip,
            'created_at' => $nowSql,
        ]);

        $isViolation = in_array($eventType, self::VIOLATION_EVENTS, true);
        $count = (int) ($waktu->pelanggaran_count ?? 0);
        $maxPelanggaran = (int) ($ujian->max_pelanggaran ?? 3);
        $autoFinished = false;

        $updateData = ['last_activity' => $nowSql];

        if ($isViolation && $waktu->selesai === null) {
            $count++;
            $updateData['pelanggaran_count'] = $count;
            if ($maxPelanggaran > 0 && $count >= $maxPelanggaran) {
                $updateData['selesai'] = 1;
                $autoFinished = true;
                Database::insert('proctor_logs', [
                    'kode' => $kode,
                    'siswa_id' => $siswaId,
                    'event_type' => 'auto_finish_violation',
                    'detail' => "Ujian diakhiri otomatis karena mencapai batas {$maxPelanggaran} pelanggaran",
                    'ip_address' => $ip,
                    'created_at' => $nowSql,
                ]);
            }
        }

        WaktuUjian::where('id', $waktu->id)->update($updateData);

        return json_response([
            'status' => 'ok',
            'is_violation' => $isViolation,
            'pelanggaran_count' => $count,
            'max_pelanggaran' => $maxPelanggaran,
            'auto_finished' => $autoFinished,
            'server_time' => date('Y-m-d\TH:i:s'),
        ]);
    }

    public function heartbeat(Request $request)
    {
        $siswaId = (int) session()->get('id');
        $kode = trim((string) $request->input('kode', ''));
        if ($siswaId <= 0 || $kode === '') {
            return json_response(['status' => 'error'], 400);
        }

        // Single indexed JOIN query instead of 2 separate ORM selects
        $row = Database::fetchOne(
            "SELECT w.id, w.selesai, w.waktu_berakhir, w.pelanggaran_count, u.max_pelanggaran
             FROM `waktu_ujian` w
             INNER JOIN `ujian` u ON u.kode = w.kode
             WHERE w.kode = ? AND w.siswa_id = ?
             LIMIT 1",
            [$kode, $siswaId]
        );
        if (!$row) {
            return json_response(['status' => 'not_found'], 404);
        }

        $nowSql = date('Y-m-d H:i:s');
        Database::query('UPDATE `waktu_ujian` SET `last_activity` = ? WHERE `id` = ?', [$nowSql, (int) $row['id']]);

        $remainingSec = null;
        if (!empty($row['waktu_berakhir'])) {
            $remainingSec = max(0, strtotime(str_replace(' ', 'T', (string) $row['waktu_berakhir'])) - time());
        }

        return json_response([
            'status' => 'ok',
            'selesai' => $row['selesai'] !== null ? 1 : 0,
            'waktu_berakhir' => $row['waktu_berakhir'],
            'remaining_seconds' => $remainingSec,
            'pelanggaran_count' => (int) ($row['pelanggaran_count'] ?? 0),
            'max_pelanggaran' => (int) ($row['max_pelanggaran'] ?? 3),
            'server_time' => date('Y-m-d\TH:i:s'),
        ]);
    }

    // ==================== MONITORING PROKTOR (GURU & ADMIN) ====================

    private function checkOwnerOrAdmin(Ujian $ujian): void
    {
        $role = session()->get('role');
        if ($role === 2 && (int) $ujian->guru_id !== (int) session()->get('id')) {
            abort(403, 'Anda tidak memiliki akses ke ujian ini.');
        }
    }

    private function backUrl(Ujian $ujian): string
    {
        if (session()->get('role') === 1) {
            return (int) $ujian->jenis === 1
                ? url('/admin/ujian_essay/' . $ujian->kode)
                : url('/admin/ujian/' . $ujian->kode);
        }
        return match ((int) $ujian->jenis) {
            1 => url('/guru/ujian_essay/' . $ujian->kode),
            11 => url('/guru/ujian_pg_multiple_choice/' . $ujian->kode),
            12 => url('/guru/ujian_benar_salah/' . $ujian->kode),
            13 => url('/guru/ujian_mencocokan_pernyataan/' . $ujian->kode),
            14 => url('/guru/ujian_campuran/' . $ujian->kode),
            default => url('/guru/ujian/' . $ujian->kode),
        };
    }

    public function monitor(Ujian $ujian)
    {
        $this->checkOwnerOrAdmin($ujian);
        $role = session()->get('role');
        $isAdmin = ($role === 1);

        $viewData = [
            'title' => 'Live Monitoring Proktor - ' . $ujian->nama,
            'plugin' => '',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'collapse' => '',
                'sub' => '',
            ],
            'ujian' => $ujian,
            'is_admin' => $isAdmin,
            'prefix' => $isAdmin ? '/admin' : '/guru',
            'back_url' => $this->backUrl($ujian),
        ];

        if ($isAdmin) {
            $viewData['admin'] = Admin::firstWhere('id', session()->get('id'));
        } else {
            $viewData['guru'] = Guru::firstWhere('id', session()->get('id'));
        }

        return view('proctor.monitor', $viewData);
    }

    public function monitor_data($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if (!$ujian) {
            return json_response(['status' => 'error', 'message' => 'Ujian tidak ditemukan'], 404);
        }
        $this->checkOwnerOrAdmin($ujian);

        $isEssay = ((int) $ujian->jenis === 1);
        $totalSoal = $isEssay
            ? (int) (Database::fetchOne('SELECT COUNT(*) AS c FROM detail_essay WHERE kode = ?', [$kode])['c'] ?? 0)
            : (int) (Database::fetchOne('SELECT COUNT(*) AS c FROM detail_ujian WHERE kode = ?', [$kode])['c'] ?? 0);

        // Single aggregated LEFT JOIN instead of 3 correlated subqueries per student (10x faster at 300+ students)
        if ($isEssay) {
            $rows = Database::fetchAll(
                "SELECT w.*, s.nis, s.nama_siswa, s.email,
                        COALESCE(agg.terjawab, 0) AS terjawab,
                        0 AS total_ragu,
                        COALESCE(agg.skor_essay, 0) AS skor_essay
                 FROM waktu_ujian w
                 INNER JOIN siswa s ON s.id = w.siswa_id
                 LEFT JOIN (
                     SELECT siswa_id,
                            SUM(CASE WHEN jawaban IS NOT NULL AND jawaban != '' THEN 1 ELSE 0 END) AS terjawab,
                            COALESCE(SUM(nilai), 0) AS skor_essay
                     FROM essay_siswa
                     WHERE kode = ?
                     GROUP BY siswa_id
                 ) agg ON agg.siswa_id = w.siswa_id
                 WHERE w.kode = ?
                 ORDER BY s.nama_siswa ASC",
                [$kode, $kode]
            );
        } else {
            $rows = Database::fetchAll(
                "SELECT w.*, s.nis, s.nama_siswa, s.email,
                        COALESCE(agg.terjawab, 0) AS terjawab,
                        COALESCE(agg.total_ragu, 0) AS total_ragu,
                        COALESCE(agg.total_benar, 0) AS total_benar
                 FROM waktu_ujian w
                 INNER JOIN siswa s ON s.id = w.siswa_id
                 LEFT JOIN (
                     SELECT siswa_id,
                            SUM(CASE WHEN jawaban IS NOT NULL AND jawaban != '' THEN 1 ELSE 0 END) AS terjawab,
                            SUM(CASE WHEN ragu = 1 THEN 1 ELSE 0 END) AS total_ragu,
                            COALESCE(SUM(benar), 0) AS total_benar
                     FROM pg_siswa
                     WHERE kode = ?
                     GROUP BY siswa_id
                 ) agg ON agg.siswa_id = w.siswa_id
                 WHERE w.kode = ?
                 ORDER BY s.nama_siswa ASC",
                [$kode, $kode]
            );
        }

        $nowTs = time();
        $summary = [
            'total_siswa' => count($rows),
            'online' => 0,
            'berjalan' => 0,
            'selesai' => 0,
            'expired' => 0,
            'belum' => 0,
            'total_pelanggaran' => 0,
        ];

        $students = [];
        foreach ($rows as $r) {
            $selesai = $r['selesai'] !== null;
            $hasStart = !empty($r['waktu_berakhir']);
            $endTs = $hasStart ? strtotime(str_replace(' ', 'T', (string) $r['waktu_berakhir'])) : null;
            $remainingSec = ($endTs !== null && !$selesai) ? max(0, $endTs - $nowTs) : 0;

            $lastActTs = !empty($r['last_activity']) ? strtotime((string) $r['last_activity']) : null;
            // Heartbeat interval is 45s (+ jitter), so 95s threshold avoids false-offline flickers
            $isOnline = (!$selesai && $lastActTs !== null && ($nowTs - $lastActTs) <= 95);

            if ($selesai) {
                $status = 'selesai';
                $summary['selesai']++;
            } elseif (!$hasStart) {
                $status = 'belum';
                $summary['belum']++;
            } elseif ($remainingSec <= 0) {
                $status = 'expired';
                $summary['expired']++;
            } else {
                $status = 'berjalan';
                $summary['berjalan']++;
            }

            if ($isOnline) {
                $summary['online']++;
            }

            $pelanggaran = (int) ($r['pelanggaran_count'] ?? 0);
            $summary['total_pelanggaran'] += $pelanggaran;

            $students[] = [
                'siswa_id' => (int) $r['siswa_id'],
                'nis' => $r['nis'],
                'nama_siswa' => $r['nama_siswa'],
                'status' => $status,
                'online' => $isOnline,
                'last_activity' => $r['last_activity'] ? date('H:i:s', strtotime((string) $r['last_activity'])) : '-',
                'waktu_berakhir' => $r['waktu_berakhir'] ? str_replace('T', ' ', (string) $r['waktu_berakhir']) : '-',
                'remaining_seconds' => $remainingSec,
                'terjawab' => (int) ($r['terjawab'] ?? 0),
                'total_soal' => $totalSoal,
                'ragu' => (int) ($r['total_ragu'] ?? 0),
                'pelanggaran' => $pelanggaran,
            ];
        }

        $recentLogs = Database::fetchAll(
            "SELECT l.*, s.nama_siswa, s.nis
             FROM proctor_logs l
             LEFT JOIN siswa s ON s.id = l.siswa_id
             WHERE l.kode = ?
             ORDER BY l.id DESC
             LIMIT 30",
            [$kode]
        );

        return json_response([
            'status' => 'ok',
            'server_time' => date('H:i:s'),
            'summary' => $summary,
            'ujian' => [
                'kode' => $ujian->kode,
                'nama' => $ujian->nama,
                'jenis' => (int) $ujian->jenis,
                'total_soal' => $totalSoal,
                'waktu_mulai' => $ujian->waktu_mulai,
                'waktu_selesai' => $ujian->waktu_selesai,
                'tampil_nilai' => (int) ($ujian->tampil_nilai ?? 1),
                'fullscreen_mode' => (int) ($ujian->fullscreen_mode ?? 1),
                'max_pelanggaran' => (int) ($ujian->max_pelanggaran ?? 3),
            ],
            'students' => $students,
            'recent_logs' => $recentLogs,
        ]);
    }

    public function student_logs($kode, $siswa_id)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if (!$ujian) {
            return json_response(['status' => 'error'], 404);
        }
        $this->checkOwnerOrAdmin($ujian);

        $logs = Database::fetchAll(
            "SELECT * FROM proctor_logs WHERE kode = ? AND siswa_id = ? ORDER BY id DESC LIMIT 100",
            [$kode, (int) $siswa_id]
        );
        return json_response(['status' => 'ok', 'logs' => $logs]);
    }

    public function update_settings(Request $request, $kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if (!$ujian) {
            return json_response(['status' => 'error', 'message' => 'Ujian tidak ditemukan'], 404);
        }
        $this->checkOwnerOrAdmin($ujian);

        $mulaiRaw = trim((string) $request->input('waktu_mulai', ''));
        $selesaiRaw = trim((string) $request->input('waktu_selesai', ''));
        $waktuMulai = $mulaiRaw !== '' ? date('Y-m-d H:i:s', strtotime($mulaiRaw)) : null;
        $waktuSelesai = $selesaiRaw !== '' ? date('Y-m-d H:i:s', strtotime($selesaiRaw)) : null;

        $data = [
            'waktu_mulai' => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'tampil_nilai' => (int) $request->input('tampil_nilai', 1) ? 1 : 0,
            'fullscreen_mode' => (int) $request->input('fullscreen_mode', 1) ? 1 : 0,
            'max_pelanggaran' => max(0, (int) $request->input('max_pelanggaran', 3)),
        ];

        Ujian::where('kode', $kode)->update($data);

        if ($request->input('ajax')) {
            return json_response(['status' => 'ok', 'data' => $data]);
        }

        $prefix = session()->get('role') === 1 ? '/admin' : '/guru';
        return redirect($prefix . '/ujian_monitor/' . $kode)
            ->with('pesan', swal_msg('Berhasil!', 'Pengaturan jadwal & keamanan ujian disimpan!', 'success'));
    }

    public function tambah_waktu(Request $request, $kode, $siswa_id)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if (!$ujian) {
            return json_response(['status' => 'error'], 404);
        }
        $this->checkOwnerOrAdmin($ujian);

        $menit = max(1, (int) $request->input('menit', 10));
        $waktu = WaktuUjian::where('kode', $kode)->where('siswa_id', (int) $siswa_id)->first();
        if (!$waktu) {
            return json_response(['status' => 'error', 'message' => 'Data siswa tidak ditemukan'], 404);
        }

        $baseTs = (!empty($waktu->waktu_berakhir) && strtotime(str_replace(' ', 'T', (string) $waktu->waktu_berakhir)) > time())
            ? strtotime(str_replace(' ', 'T', (string) $waktu->waktu_berakhir))
            : time();

        $newEnd = date('Y-m-d\TH:i', $baseTs + ($menit * 60));
        WaktuUjian::where('id', $waktu->id)->update([
            'waktu_berakhir' => $newEnd,
            'selesai' => null,
        ]);

        Database::insert('proctor_logs', [
            'kode' => $kode,
            'siswa_id' => (int) $siswa_id,
            'event_type' => 'proctor_add_time',
            'detail' => "Proktor menambah waktu +{$menit} menit (berakhir: {$newEnd})",
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return json_response(['status' => 'ok', 'waktu_berakhir' => $newEnd]);
    }

    public function paksa_selesai(Request $request, $kode, $siswa_id)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        if (!$ujian) {
            return json_response(['status' => 'error'], 404);
        }
        $this->checkOwnerOrAdmin($ujian);

        WaktuUjian::where('kode', $kode)->where('siswa_id', (int) $siswa_id)->update([
            'selesai' => 1,
        ]);

        Database::insert('proctor_logs', [
            'kode' => $kode,
            'siswa_id' => (int) $siswa_id,
            'event_type' => 'proctor_force_finish',
            'detail' => 'Ujian dihentikan paksa oleh Proktor/Guru',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return json_response(['status' => 'ok']);
    }
}
