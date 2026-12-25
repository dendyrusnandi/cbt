<?php

class UjianSiswaController
{
    private function getNotif($siswaId): array
    {
        $notifTugas = TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get();
        $notifUjian = WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get();
        $notifMateri = Notifikasi::where('siswa_id', $siswaId)->get();

        // Preload relations to eliminate N+1 queries in top navbar
        $materis = Model::preloadRelation($notifMateri, 'materi', Materi::class, 'kode', 'kode');
        Model::preloadRelation($materis, 'mapel', Mapel::class, 'mapel_id', 'id');

        $tugass = Model::preloadRelation($notifTugas, 'tugas', Tugas::class, 'kode', 'kode');
        Model::preloadRelation($tugass, 'mapel', Mapel::class, 'mapel_id', 'id');

        $ujians = Model::preloadRelation($notifUjian, 'ujian', Ujian::class, 'kode', 'kode');
        Model::preloadRelation($ujians, 'mapel', Mapel::class, 'mapel_id', 'id');

        return [
            'notif_tugas' => $notifTugas,
            'notif_ujian' => $notifUjian,
            'notif_materi' => $notifMateri,
        ];
    }

    private function emptyNotif(): array
    {
        return [
            'notif_tugas' => new Collection([]),
            'notif_ujian' => new Collection([]),
            'notif_materi' => new Collection([]),
        ];
    }

    private function ewPlugin(): string
    {
        return '
            <link href="' . url('/assets') . '/ew/css/style.css" rel="stylesheet" type="text/css" />
            <script src="' . url('/assets') . '/ew/js/examwizard.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
        ';
    }

    private function initPgSiswa(Ujian $ujian, $siswaId, ?WaktuUjian &$waktuOut = null): Collection
    {
        // Fast path: already initialized (avoids opening a DB transaction on reload/resume)
        $existing = PgSiswa::where('kode', $ujian->kode)->where('siswa_id', $siswaId)->get();
        if ($existing->isEmpty()) {
            $details = DetailUjian::where('kode', $ujian->kode)->get();
            $ujian->setRelation('detailujian', $details);

            $data = [];
            foreach ($details as $soal) {
                $data[] = [
                    'detail_ujian_id' => $soal->id,
                    'kode' => $soal->kode,
                    'siswa_id' => $siswaId,
                ];
            }

            if ((int) $ujian->acak === 1) {
                shuffle($data);
            }

            $waktu_berakhir = date('Y-m-d\TH:i', strtotime("+{$ujian->jam} hour +{$ujian->menit} minute"));
            Database::transaction(function () use ($ujian, $siswaId, $data, $waktu_berakhir) {
                $recheck = Database::fetchOne(
                    'SELECT 1 FROM `pg_siswa` WHERE `kode` = ? AND `siswa_id` = ? LIMIT 1',
                    [$ujian->kode, $siswaId]
                );
                if (!$recheck) {
                    Database::query(
                        'UPDATE `waktu_ujian` SET `waktu_berakhir` = ? WHERE `kode` = ? AND `siswa_id` = ? AND `waktu_berakhir` IS NULL',
                        [$waktu_berakhir, $ujian->kode, $siswaId]
                    );
                    if (!empty($data)) {
                        Database::insertIgnoreBatch('pg_siswa', $data);
                    }
                }
            });

            $existing = PgSiswa::where('kode', $ujian->kode)->where('siswa_id', $siswaId)->get();
            if ($waktuOut !== null && $waktuOut->waktu_berakhir === null) {
                $waktuOut->waktu_berakhir = $waktu_berakhir;
            }
        }

        // Eager-load detailujian in 1 query (prevents 50+ N+1 queries per student)
        $loadedDetails = Model::preloadRelation($existing, 'detailujian', DetailUjian::class, 'detail_ujian_id', 'id');
        if ($loadedDetails->isNotEmpty()) {
            $ujian->setRelation('detailujian', $loadedDetails);
        }

        return $existing;
    }

    public function index()
    {
        $siswaId = session()->get('id');
        $notif = $this->getNotif($siswaId);
        $ujian = WaktuUjian::where('siswa_id', $siswaId)->orderBy('id', 'desc')->get();

        // Preload exam + mapel + kelas in 3 queries instead of 30+ N+1 queries
        $exams = Model::preloadRelation($ujian, 'ujian', Ujian::class, 'kode', 'kode');
        Model::preloadRelation($exams, 'mapel', Mapel::class, 'mapel_id', 'id');
        Model::preloadRelation($exams, 'kelas', Kelas::class, 'kelas_id', 'id');

        $hasOngoing = false;
        foreach ($ujian as $w) {
            if ($w->waktu_berakhir !== null && $w->selesai === null) {
                $hasOngoing = true;
                break;
            }
        }

        return view('siswa.ujian.index', [
            'title' => 'Data Ujian',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'hide_materi' => $hasOngoing,
            ],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'notif_tugas' => $notif['notif_tugas'],
            'notif_materi' => $notif['notif_materi'],
            'notif_ujian' => $notif['notif_ujian'],
            'ujian' => $ujian,
        ]);
    }

    // ==================== PG (jenis = 0) ====================

    private function checkScheduleOrRedirect(Ujian $ujian, $siswaId, ?WaktuUjian &$waktuOut = null): ?RedirectResponse
    {
        $waktuOut = WaktuUjian::where('kode', $ujian->kode)->where('siswa_id', $siswaId)->first();
        $check = ProctorController::checkSchedule($ujian, $waktuOut);
        if (!$check['allowed']) {
            return redirect('/siswa/ujian')->with('pesan', swal_msg('Jadwal Ujian', $check['message'], 'warning'));
        }
        return null;
    }

    public function show(Ujian $ujian)
    {
        $siswaId = session()->get('id');
        $waktu_ujian = null;
        if ($redir = $this->checkScheduleOrRedirect($ujian, $siswaId, $waktu_ujian)) return $redir;
        $pg_siswa = $this->initPgSiswa($ujian, $siswaId, $waktu_ujian);
        $notif = $this->emptyNotif();

        return view('siswa.ujian.show', [
            'title' => 'Ujian Pilihan Ganda',
            'plugin' => $this->ewPlugin(),
            'menu' => ['menu' => 'ujian', 'expanded' => 'ujian', 'hide_materi' => ($waktu_ujian && $waktu_ujian->selesai === null)],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'notif_tugas' => $notif['notif_tugas'],
            'notif_materi' => $notif['notif_materi'],
            'notif_ujian' => $notif['notif_ujian'],
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian,
        ]);
    }

    public function store(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian/' . $request->kode)->with('pesan', swal_msg('Success!', 'ujian sudah dikerjakan!', 'success'));
    }

    public function simpan_pg(Request $request)
    {
        $row = Database::fetchOne('SELECT `jawaban` FROM `detail_ujian` WHERE `id` = ? LIMIT 1', [(int) $request->idDetail]);
        $jawaban = (string) $request->jawaban;
        $benar = ($row && $jawaban == $row['jawaban']) ? 1 : 0;

        try {
            Database::query(
                'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = ? WHERE `id` = ?',
                [$jawaban, $benar, (int) $request->id_pg]
            );
            echo 'jawaban dikirim';
        } catch (Throwable $e) {
            echo $e->getMessage();
        }
    }

    public function ragu_pg(Request $request)
    {
        $ragu = ($request->ragu === '' || $request->ragu === 'null') ? null : $request->ragu;
        Database::query('UPDATE `pg_siswa` SET `ragu` = ? WHERE `id` = ?', [$ragu, (int) $request->id_pg]);
        echo 'checked ragu';
    }

    // ==================== ESSAY (jenis = 1) ====================

    public function essay(Ujian $ujian)
    {
        $siswaId = session()->get('id');
        $waktu_ujian = null;
        if ($redir = $this->checkScheduleOrRedirect($ujian, $siswaId, $waktu_ujian)) return $redir;

        $essay_siswa = EssaySiswa::where('kode', $ujian->kode)->where('siswa_id', $siswaId)->get();
        if ($essay_siswa->isEmpty()) {
            $details = DetailEssay::where('kode', $ujian->kode)->get();
            $ujian->setRelation('detailessay', $details);

            $data = [];
            foreach ($details as $soal) {
                $data[] = [
                    'detail_ujian_id' => $soal->id,
                    'kode' => $soal->kode,
                    'siswa_id' => $siswaId,
                ];
            }

            $waktu_berakhir = date('Y-m-d\TH:i', strtotime("+{$ujian->jam} hour +{$ujian->menit} minute"));
            Database::transaction(function () use ($ujian, $siswaId, $data, $waktu_berakhir) {
                $recheck = Database::fetchOne(
                    'SELECT 1 FROM `essay_siswa` WHERE `kode` = ? AND `siswa_id` = ? LIMIT 1',
                    [$ujian->kode, $siswaId]
                );
                if (!$recheck) {
                    Database::query(
                        'UPDATE `waktu_ujian` SET `waktu_berakhir` = ? WHERE `kode` = ? AND `siswa_id` = ? AND `waktu_berakhir` IS NULL',
                        [$waktu_berakhir, $ujian->kode, $siswaId]
                    );
                    if (!empty($data)) {
                        Database::insertIgnoreBatch('essay_siswa', $data);
                    }
                }
            });

            $essay_siswa = EssaySiswa::where('kode', $ujian->kode)->where('siswa_id', $siswaId)->get();
            if ($waktu_ujian !== null && $waktu_ujian->waktu_berakhir === null) {
                $waktu_ujian->waktu_berakhir = $waktu_berakhir;
            }
        }

        $loadedDetails = Model::preloadRelation($essay_siswa, 'detailessay', DetailEssay::class, 'detail_ujian_id', 'id');
        if ($loadedDetails->isNotEmpty()) {
            $ujian->setRelation('detailessay', $loadedDetails);
        }

        $notif = $this->emptyNotif();

        return view('siswa.ujian.show-essay', [
            'title' => 'Ujian Subjektif',
            'plugin' => $this->ewPlugin(),
            'menu' => ['menu' => 'ujian', 'expanded' => 'ujian', 'hide_materi' => ($waktu_ujian && $waktu_ujian->selesai === null)],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'notif_tugas' => $notif['notif_tugas'],
            'notif_materi' => $notif['notif_materi'],
            'notif_ujian' => $notif['notif_ujian'],
            'ujian' => $ujian,
            'essay_siswa' => $essay_siswa,
            'waktu_ujian' => $waktu_ujian,
        ]);
    }

    public function store_essay(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_essay/' . $request->kode)->with('pesan', swal_msg('Success!', 'ujian sudah dikerjakan!', 'success'));
    }

    public function simpan_essay(Request $request)
    {
        $jawaban = (string) $request->jawaban;
        $kunci = Database::fetchOne('SELECT `kunci_jawaban`, `bobot` FROM `detail_essay` WHERE `id` = ? LIMIT 1', [(int) $request->idDetail]);
        $nilai = null;
        if ($kunci && !empty($kunci['kunci_jawaban']) && trim($jawaban) !== '') {
            $nilai = $this->autoNilaiEssay($jawaban, (string) $kunci['kunci_jawaban'], (int) ($kunci['bobot'] ?: 10));
        }

        try {
            if ($nilai !== null) {
                Database::query('UPDATE `essay_siswa` SET `jawaban` = ?, `nilai` = ? WHERE `id` = ?', [$jawaban, $nilai, (int) $request->id_essay]);
            } else {
                Database::query('UPDATE `essay_siswa` SET `jawaban` = ? WHERE `id` = ?', [$jawaban, (int) $request->id_essay]);
            }
            echo 'jawaban dikirim';
        } catch (Throwable $e) {
            echo $e->getMessage();
        }
    }

    private function autoNilaiEssay(string $jawaban, string $kunci, int $bobot): float
    {
        $jawaban = strtolower(strip_tags(trim($jawaban)));
        $kunci = strtolower(strip_tags(trim($kunci)));

        similar_text($jawaban, $kunci, $pctChar);

        $stopWords = ['yang', 'dan', 'di', 'ke', 'dari', 'adalah', 'ini', 'itu', 'dengan', 'untuk', 'pada', 'atau', 'juga', 'tidak', 'bisa', 'ada', 'karena', 'jika', 'maka', 'oleh', 'dalam', 'sudah', 'akan', 'dapat', 'sebagai'];
        $kataKunci = array_diff(array_unique(preg_split('/\s+/', $kunci)), $stopWords);
        $kataKunci = array_filter($kataKunci, fn($k) => strlen($k) > 2);

        $cocok = 0;
        foreach ($kataKunci as $kata) {
            if (str_contains($jawaban, $kata)) $cocok++;
        }
        $pctKata = count($kataKunci) > 0 ? ($cocok / count($kataKunci)) * 100 : 0;

        $skor = ($pctChar * 0.4) + ($pctKata * 0.6);
        return round(($skor / 100) * $bobot, 1);
    }

    public function ragu_essay(Request $request)
    {
        $ragu = ($request->ragu === '' || $request->ragu === 'null') ? null : $request->ragu;
        Database::query('UPDATE `essay_siswa` SET `ragu` = ? WHERE `id` = ?', [$ragu, (int) $request->id_essay]);
        echo 'checked ragu';
    }

    // ==================== PG MULTIPLE CHOICE (jenis = 11) ====================

    public function pg_multiple_choice(Ujian $ujian)
    {
        $siswaId = session()->get('id');
        $waktu_ujian = null;
        if ($redir = $this->checkScheduleOrRedirect($ujian, $siswaId, $waktu_ujian)) return $redir;
        $pg_siswa = $this->initPgSiswa($ujian, $siswaId, $waktu_ujian);
        $notif = $this->emptyNotif();

        return view('siswa.ujian.show_pg_multiple_choice', [
            'title' => 'Ujian Pilihan Ganda Multiple Choice',
            'plugin' => $this->ewPlugin(),
            'menu' => ['menu' => 'ujian', 'expanded' => 'ujian', 'hide_materi' => ($waktu_ujian && $waktu_ujian->selesai === null)],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'notif_tugas' => $notif['notif_tugas'],
            'notif_materi' => $notif['notif_materi'],
            'notif_ujian' => $notif['notif_ujian'],
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian,
        ]);
    }

    public function store_pg_multiple_choice(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_pg_multiple_choice/' . $request->kode)->with('pesan', swal_msg('Success!', 'ujian sudah dikerjakan!', 'success'));
    }

    public function simpan_pg_multiple_choice(Request $request)
    {
        $id_detail_ujian = (int) $request->idDetail;
        $jawaban = (string) $request->jawaban;
        $row = Database::fetchOne('SELECT `jawaban` FROM `detail_ujian` WHERE `id` = ? LIMIT 1', [$id_detail_ujian]);

        $kunciArr = str_split((string) ($row['jawaban'] ?? ''));
        $siswaArr = str_split($jawaban);
        sort($kunciArr);
        sort($siswaArr);

        $benar = (implode('', $kunciArr) === implode('', $siswaArr) && $jawaban !== '') ? 1 : 0;

        try {
            Database::query(
                'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = ? WHERE `id` = ?',
                [$jawaban === '' ? null : $jawaban, $jawaban === '' ? null : $benar, (int) $request->id_pg]
            );
            echo $jawaban === '' ? $id_detail_ujian : 'jawaban dikirim';
        } catch (Throwable $e) {
            echo $e->getMessage();
        }
    }

    public function ragu_pg_multiple_choice(Request $request)
    {
        $this->ragu_pg($request);
    }

    // ==================== BENAR SALAH (jenis = 12) ====================

    public function benar_salah(Ujian $ujian)
    {
        $siswaId = session()->get('id');
        $waktu_ujian = null;
        if ($redir = $this->checkScheduleOrRedirect($ujian, $siswaId, $waktu_ujian)) return $redir;
        $pg_siswa = $this->initPgSiswa($ujian, $siswaId, $waktu_ujian);
        $notif = $this->emptyNotif();

        return view('siswa.ujian.show_benar_salah', [
            'title' => 'Ujian Benar Salah',
            'plugin' => $this->ewPlugin(),
            'menu' => ['menu' => 'ujian', 'expanded' => 'ujian', 'hide_materi' => ($waktu_ujian && $waktu_ujian->selesai === null)],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'notif_tugas' => $notif['notif_tugas'],
            'notif_materi' => $notif['notif_materi'],
            'notif_ujian' => $notif['notif_ujian'],
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian,
        ]);
    }

    public function store_benar_salah(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_benar_salah/' . $request->kode)->with('pesan', swal_msg('Success!', 'ujian sudah dikerjakan!', 'success'));
    }

    public function simpan_benar_salah(Request $request)
    {
        $row = Database::fetchOne('SELECT `jawaban` FROM `detail_ujian` WHERE `id` = ? LIMIT 1', [(int) $request->idDetail]);
        $jawaban = (string) $request->jawaban;

        $kunciArr = str_split((string) ($row['jawaban'] ?? ''));
        $siswaArr = str_split($jawaban);
        sort($kunciArr);
        sort($siswaArr);

        $benar = (implode('', $kunciArr) === implode('', $siswaArr)) ? 1 : 0;

        try {
            Database::query(
                'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = ? WHERE `id` = ?',
                [$jawaban, $benar, (int) $request->id_pg]
            );
            echo 'jawaban dikirim';
        } catch (Throwable $e) {
            echo $e->getMessage();
        }
    }

    public function ragu_benar_salah(Request $request)
    {
        $this->ragu_pg($request);
    }

    // ==================== MENCOCOKAN PERNYATAAN (jenis = 13) ====================

    public function mencocokan_pernyataan(Ujian $ujian)
    {
        $siswaId = session()->get('id');
        $waktu_ujian = null;
        if ($redir = $this->checkScheduleOrRedirect($ujian, $siswaId, $waktu_ujian)) return $redir;
        $pg_siswa = $this->initPgSiswa($ujian, $siswaId, $waktu_ujian);
        $notif = $this->emptyNotif();

        return view('siswa.ujian.show_mencocokan_pernyataan', [
            'title' => 'Ujian Mencocokan Pernyataan',
            'plugin' => $this->ewPlugin(),
            'menu' => ['menu' => 'ujian', 'expanded' => 'ujian', 'hide_materi' => ($waktu_ujian && $waktu_ujian->selesai === null)],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'notif_tugas' => $notif['notif_tugas'],
            'notif_materi' => $notif['notif_materi'],
            'notif_ujian' => $notif['notif_ujian'],
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian,
        ]);
    }

    public function store_mencocokan_pernyataan(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_mencocokan_pernyataan/' . $request->kode)->with('pesan', swal_msg('Success!', 'ujian sudah dikerjakan!', 'success'));
    }

    public function simpan_mencocokan_pernyataan(Request $request)
    {
        $jawaban = (string) $request->jawaban;
        $trimmed = substr($jawaban, 0, -1);
        $jawaban_siswa = $trimmed === '' ? [] : explode(';', $trimmed);
        $jawaban_final_siswa = '';
        $cek_benar = 0;

        foreach ($jawaban_siswa as $item) {
            if ($item === '') continue;
            $left = substr($item, 5, 1);
            $right = substr($item, 16, 1);
            if ($left === $right && $left !== '') {
                $cek_benar++;
            }
            $jawaban_final_siswa .= $left . $right;
        }

        $jawaban_final_siswa = $jawaban_final_siswa !== '' ? $jawaban_final_siswa : null;

        try {
            Database::query(
                'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = ? WHERE `id` = ?',
                [$jawaban_final_siswa, $jawaban_final_siswa === null ? null : $cek_benar, (int) $request->id_pg]
            );
            echo 'jawaban dikirim';
        } catch (Throwable $e) {
            echo $e->getMessage();
        }
    }

    public function ragu_mencocokan_pernyataan(Request $request)
    {
        $this->ragu_pg($request);
    }

    // ==================== CAMPURAN / OBJEKTIF (jenis = 14) ====================

    public function campuran(Ujian $ujian)
    {
        $siswaId = session()->get('id');
        $waktu_ujian = null;
        if ($redir = $this->checkScheduleOrRedirect($ujian, $siswaId, $waktu_ujian)) return $redir;
        $pg_siswa = $this->initPgSiswa($ujian, $siswaId, $waktu_ujian);
        $notif = $this->emptyNotif();

        return view('siswa.ujian.show_campuran', [
            'title' => 'Ujian Soal Objektif',
            'plugin' => $this->ewPlugin(),
            'menu' => ['menu' => 'ujian', 'expanded' => 'ujian', 'hide_materi' => ($waktu_ujian && $waktu_ujian->selesai === null)],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'notif_tugas' => $notif['notif_tugas'],
            'notif_materi' => $notif['notif_materi'],
            'notif_ujian' => $notif['notif_ujian'],
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian,
        ]);
    }

    public function store_campuran(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_campuran/' . $request->kode)->with('pesan', swal_msg('Success!', 'ujian sudah dikerjakan!', 'success'));
    }

    public function simpan_campuran(Request $request)
    {
        $this->simpan_pg_multiple_choice($request);
    }

    public function simpan_campuran_essay(Request $request)
    {
        $id_detail_ujian = (int) $request->idDetail;
        $id_pg = (int) $request->id_pg;
        $jawaban = (string) $request->jawaban;

        $jwbDb = trim($jawaban) === '' ? null : $jawaban;
        $nilaiEssay = null;
        $hasNilaiUpdate = false;

        if ($jwbDb === null) {
            $nilaiEssay = 0;
            $hasNilaiUpdate = true;
        } else {
            $detail = Database::fetchOne('SELECT `jawaban`, `bobot` FROM `detail_ujian` WHERE `id` = ? LIMIT 1', [$id_detail_ujian]);
            if ($detail && trim((string) ($detail['jawaban'] ?? '')) !== '') {
                $bobot = max(1, (int) ($detail['bobot'] ?: 10));
                $nilaiEssay = (int) round($this->autoNilaiEssay($jawaban, (string) $detail['jawaban'], $bobot));
                $hasNilaiUpdate = true;
            }
        }

        try {
            if ($hasNilaiUpdate) {
                Database::query(
                    'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = NULL, `nilai_essay` = ? WHERE `id` = ?',
                    [$jwbDb, $nilaiEssay, $id_pg]
                );
            } else {
                Database::query(
                    'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = NULL WHERE `id` = ?',
                    [$jwbDb, $id_pg]
                );
            }
            echo $jwbDb === null ? $id_detail_ujian : 'jawaban dikirim';
        } catch (Throwable $e) {
            echo $e->getMessage();
        }
    }

    public function ragu_campuran(Request $request)
    {
        $this->ragu_pg($request);
    }

    // ==================== UNIFIED BATCH SYNC + HEARTBEAT (SHARED HOSTING OPTIMIZED) ====================

    /**
     * Receives a batch of queued student answers/ragu flags AND performs heartbeat in 1 single request.
     * Reduces HTTP requests by 85-90% for 300 concurrent students on shared hosting.
     */
    public function sync_ujian(Request $request)
    {
        $siswaId = (int) session()->get('id');
        $kode = trim((string) $request->input('kode', ''));
        if ($siswaId <= 0 || $kode === '') {
            return json_response(['status' => 'error', 'message' => 'Invalid parameters'], 400);
        }

        // 1 indexed JOIN query for exam status + heartbeat info
        $row = Database::fetchOne(
            "SELECT w.id, w.selesai, w.waktu_berakhir, w.pelanggaran_count, u.jenis, u.max_pelanggaran
             FROM `waktu_ujian` w
             INNER JOIN `ujian` u ON u.kode = w.kode
             WHERE w.kode = ? AND w.siswa_id = ?
             LIMIT 1",
            [$kode, $siswaId]
        );
        if (!$row) {
            return json_response(['status' => 'not_found'], 404);
        }

        $itemsRaw = $request->input('items', '[]');
        $items = is_string($itemsRaw) ? json_decode($itemsRaw, true) : (is_array($itemsRaw) ? $itemsRaw : []);
        if (!is_array($items)) {
            $items = [];
        }

        $syncedCount = 0;

        // Only save answers if exam is still active (selesai IS NULL)
        if ($row['selesai'] === null && !empty($items)) {
            // Collect all referenced detail IDs to fetch keys in 1 single SQL query
            $pgDetailIds = [];
            $essayDetailIds = [];
            foreach ($items as $item) {
                if (!is_array($item)) continue;
                $act = (string) ($item['action'] ?? '');
                $d = is_array($item['data'] ?? null) ? $item['data'] : [];
                $did = (int) ($d['idDetail'] ?? 0);
                if ($did > 0) {
                    if ($act === 'simpan_essay') {
                        $essayDetailIds[$did] = $did;
                    } elseif (str_starts_with($act, 'simpan_')) {
                        $pgDetailIds[$did] = $did;
                    }
                }
            }

            $pgDetails = [];
            if (!empty($pgDetailIds)) {
                $ph = implode(',', array_fill(0, count($pgDetailIds), '?'));
                $dRows = Database::fetchAll(
                    "SELECT `id`, `jawaban`, `bobot` FROM `detail_ujian` WHERE `id` IN ({$ph})",
                    array_values($pgDetailIds)
                );
                foreach ($dRows as $dr) {
                    $pgDetails[(int) $dr['id']] = $dr;
                }
            }

            $essayDetails = [];
            if (!empty($essayDetailIds)) {
                $ph = implode(',', array_fill(0, count($essayDetailIds), '?'));
                $eRows = Database::fetchAll(
                    "SELECT `id`, `kunci_jawaban`, `bobot` FROM `detail_essay` WHERE `id` IN ({$ph})",
                    array_values($essayDetailIds)
                );
                foreach ($eRows as $er) {
                    $essayDetails[(int) $er['id']] = $er;
                }
            }

            Database::transaction(function () use ($items, $siswaId, $kode, $pgDetails, $essayDetails, &$syncedCount) {
                foreach ($items as $item) {
                    if (!is_array($item)) continue;
                    $act = (string) ($item['action'] ?? '');
                    $d = is_array($item['data'] ?? null) ? $item['data'] : [];

                    if ($act === 'simpan_pg') {
                        $idPg = (int) ($d['id_pg'] ?? 0);
                        $idDetail = (int) ($d['idDetail'] ?? 0);
                        if ($idPg <= 0) continue;
                        $jawaban = (string) ($d['jawaban'] ?? '');
                        $kunci = $pgDetails[$idDetail]['jawaban'] ?? null;
                        $benar = ($kunci !== null && $jawaban == $kunci) ? 1 : 0;
                        Database::query(
                            'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                            [$jawaban, $benar, $idPg, $siswaId, $kode]
                        );
                        $syncedCount++;
                    } elseif ($act === 'simpan_pg_multiple_choice' || $act === 'simpan_campuran') {
                        $idPg = (int) ($d['id_pg'] ?? 0);
                        $idDetail = (int) ($d['idDetail'] ?? 0);
                        if ($idPg <= 0) continue;
                        $jawaban = (string) ($d['jawaban'] ?? '');
                        $kunciArr = str_split((string) ($pgDetails[$idDetail]['jawaban'] ?? ''));
                        $siswaArr = str_split($jawaban);
                        sort($kunciArr);
                        sort($siswaArr);
                        $benar = (implode('', $kunciArr) === implode('', $siswaArr) && $jawaban !== '') ? 1 : 0;
                        Database::query(
                            'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                            [$jawaban === '' ? null : $jawaban, $jawaban === '' ? null : $benar, $idPg, $siswaId, $kode]
                        );
                        $syncedCount++;
                    } elseif ($act === 'simpan_benar_salah') {
                        $idPg = (int) ($d['id_pg'] ?? 0);
                        $idDetail = (int) ($d['idDetail'] ?? 0);
                        if ($idPg <= 0) continue;
                        $jawaban = (string) ($d['jawaban'] ?? '');
                        $kunciArr = str_split((string) ($pgDetails[$idDetail]['jawaban'] ?? ''));
                        $siswaArr = str_split($jawaban);
                        sort($kunciArr);
                        sort($siswaArr);
                        $benar = (implode('', $kunciArr) === implode('', $siswaArr)) ? 1 : 0;
                        Database::query(
                            'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                            [$jawaban, $benar, $idPg, $siswaId, $kode]
                        );
                        $syncedCount++;
                    } elseif ($act === 'simpan_mencocokan_pernyataan') {
                        $idPg = (int) ($d['id_pg'] ?? 0);
                        if ($idPg <= 0) continue;
                        $jawaban = (string) ($d['jawaban'] ?? '');
                        $trimmed = substr($jawaban, 0, -1);
                        $jawaban_siswa = $trimmed === '' ? [] : explode(';', $trimmed);
                        $jawaban_final = '';
                        $cek_benar = 0;
                        foreach ($jawaban_siswa as $pair) {
                            if ($pair === '') continue;
                            $left = substr($pair, 5, 1);
                            $right = substr($pair, 16, 1);
                            if ($left === $right && $left !== '') {
                                $cek_benar++;
                            }
                            $jawaban_final .= $left . $right;
                        }
                        $jawaban_final = $jawaban_final !== '' ? $jawaban_final : null;
                        Database::query(
                            'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                            [$jawaban_final, $jawaban_final === null ? null : $cek_benar, $idPg, $siswaId, $kode]
                        );
                        $syncedCount++;
                    } elseif ($act === 'simpan_campuran_essay') {
                        $idPg = (int) ($d['id_pg'] ?? 0);
                        $idDetail = (int) ($d['idDetail'] ?? 0);
                        if ($idPg <= 0) continue;
                        $jawaban = (string) ($d['jawaban'] ?? '');
                        $jwbDb = trim($jawaban) === '' ? null : $jawaban;
                        if ($jwbDb === null) {
                            Database::query(
                                'UPDATE `pg_siswa` SET `jawaban` = NULL, `benar` = NULL, `nilai_essay` = 0 WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                                [$idPg, $siswaId, $kode]
                            );
                        } else {
                            $det = $pgDetails[$idDetail] ?? null;
                            if ($det && trim((string) ($det['jawaban'] ?? '')) !== '') {
                                $bobot = max(1, (int) ($det['bobot'] ?: 10));
                                $est = (int) round($this->autoNilaiEssay($jawaban, (string) $det['jawaban'], $bobot));
                                Database::query(
                                    'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = NULL, `nilai_essay` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                                    [$jwbDb, $est, $idPg, $siswaId, $kode]
                                );
                            } else {
                                Database::query(
                                    'UPDATE `pg_siswa` SET `jawaban` = ?, `benar` = NULL WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                                    [$jwbDb, $idPg, $siswaId, $kode]
                                );
                            }
                        }
                        $syncedCount++;
                    } elseif ($act === 'simpan_essay') {
                        $idEssay = (int) ($d['id_essay'] ?? 0);
                        $idDetail = (int) ($d['idDetail'] ?? 0);
                        if ($idEssay <= 0) continue;
                        $jawaban = (string) ($d['jawaban'] ?? '');
                        $det = $essayDetails[$idDetail] ?? null;
                        if ($det && !empty($det['kunci_jawaban']) && trim($jawaban) !== '') {
                            $nilai = $this->autoNilaiEssay($jawaban, (string) $det['kunci_jawaban'], (int) ($det['bobot'] ?: 10));
                            Database::query(
                                'UPDATE `essay_siswa` SET `jawaban` = ?, `nilai` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                                [$jawaban, $nilai, $idEssay, $siswaId, $kode]
                            );
                        } else {
                            Database::query(
                                'UPDATE `essay_siswa` SET `jawaban` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                                [$jawaban, $idEssay, $siswaId, $kode]
                            );
                        }
                        $syncedCount++;
                    } elseif (in_array($act, ['ragu_pg', 'ragu_pg_multiple_choice', 'ragu_benar_salah', 'ragu_mencocokan_pernyataan', 'ragu_campuran'], true)) {
                        $idPg = (int) ($d['id_pg'] ?? 0);
                        if ($idPg <= 0) continue;
                        $raguRaw = $d['ragu'] ?? null;
                        $ragu = ($raguRaw === '' || $raguRaw === 'null' || $raguRaw === null) ? null : $raguRaw;
                        Database::query(
                            'UPDATE `pg_siswa` SET `ragu` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                            [$ragu, $idPg, $siswaId, $kode]
                        );
                        $syncedCount++;
                    } elseif ($act === 'ragu_essay') {
                        $idEssay = (int) ($d['id_essay'] ?? 0);
                        if ($idEssay <= 0) continue;
                        $raguRaw = $d['ragu'] ?? null;
                        $ragu = ($raguRaw === '' || $raguRaw === 'null' || $raguRaw === null) ? null : $raguRaw;
                        Database::query(
                            'UPDATE `essay_siswa` SET `ragu` = ? WHERE `id` = ? AND `siswa_id` = ? AND `kode` = ?',
                            [$ragu, $idEssay, $siswaId, $kode]
                        );
                        $syncedCount++;
                    }
                }
            });
        }

        // Update heartbeat timestamp in 1 query
        Database::query('UPDATE `waktu_ujian` SET `last_activity` = ? WHERE `id` = ?', [date('Y-m-d H:i:s'), (int) $row['id']]);

        $remainingSec = null;
        if (!empty($row['waktu_berakhir'])) {
            $remainingSec = max(0, strtotime(str_replace(' ', 'T', (string) $row['waktu_berakhir'])) - time());
        }

        return json_response([
            'status' => 'ok',
            'synced' => $syncedCount,
            'selesai' => $row['selesai'] !== null ? 1 : 0,
            'waktu_berakhir' => $row['waktu_berakhir'],
            'remaining_seconds' => $remainingSec,
            'pelanggaran_count' => (int) ($row['pelanggaran_count'] ?? 0),
            'max_pelanggaran' => (int) ($row['max_pelanggaran'] ?? 3),
            'server_time' => date('Y-m-d\TH:i:s'),
        ]);
    }
}
