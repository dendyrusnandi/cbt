<?php

class GuruController
{
    public function index()
    {
        $guruId = (int) session()->get('id');
        $now = date('Y-m-d\TH:i');

        $ujianList = Database::fetchAll(
            "SELECT u.*, k.nama_kelas, m.nama_mapel,
                CASE WHEN u.jenis = 1
                    THEN (SELECT COUNT(*) FROM detail_essay de WHERE de.kode = u.kode)
                    ELSE (SELECT COUNT(*) FROM detail_ujian du WHERE du.kode = u.kode)
                END AS jumlah_soal,
                (SELECT COUNT(*) FROM waktu_ujian w WHERE w.kode = u.kode) AS total_peserta,
                (SELECT COUNT(*) FROM waktu_ujian w WHERE w.kode = u.kode AND w.selesai = 1) AS total_selesai,
                (SELECT COUNT(*) FROM waktu_ujian w WHERE w.kode = u.kode AND w.selesai IS NULL AND w.waktu_berakhir IS NOT NULL AND REPLACE(w.waktu_berakhir, ' ', 'T') >= ?) AS total_berjalan,
                (SELECT COUNT(*) FROM waktu_ujian w WHERE w.kode = u.kode AND w.selesai IS NULL AND w.waktu_berakhir IS NOT NULL AND REPLACE(w.waktu_berakhir, ' ', 'T') < ?) AS total_expired,
                (SELECT COUNT(*) FROM waktu_ujian w WHERE w.kode = u.kode AND w.selesai IS NULL AND w.waktu_berakhir IS NULL) AS total_belum
             FROM ujian u
             LEFT JOIN kelas k ON k.id = u.kelas_id
             LEFT JOIN mapel m ON m.id = u.mapel_id
             WHERE u.guru_id = ?
             ORDER BY u.id DESC",
            [$now, $now, $guruId]
        );

        $stats = [
            'total_ujian' => count($ujianList),
            'ujian_objektif' => 0,
            'ujian_essay' => 0,
            'ujian_berjalan' => 0,
            'total_soal_ujian' => 0,
            'soal_objektif' => 0,
            'soal_essay' => 0,
            'peserta_total' => 0,
            'peserta_selesai' => 0,
            'peserta_berjalan' => 0,
            'peserta_expired' => 0,
            'peserta_belum' => 0,
        ];

        foreach ($ujianList as $u) {
            $j = (int) $u['jenis'];
            $js = (int) $u['jumlah_soal'];
            if ($j === 1) {
                $stats['ujian_essay']++;
                $stats['soal_essay'] += $js;
            } else {
                $stats['ujian_objektif']++;
                $stats['soal_objektif'] += $js;
            }
            $stats['total_soal_ujian'] += $js;
            if ((int) $u['total_berjalan'] > 0) {
                $stats['ujian_berjalan']++;
            }
            $stats['peserta_total'] += (int) $u['total_peserta'];
            $stats['peserta_selesai'] += (int) $u['total_selesai'];
            $stats['peserta_berjalan'] += (int) $u['total_berjalan'];
            $stats['peserta_expired'] += (int) $u['total_expired'];
            $stats['peserta_belum'] += (int) $u['total_belum'];
        }

        $bankRow = Database::fetchOne(
            "SELECT COUNT(*) AS total_bank, COALESCE(SUM(total_soal), 0) AS total_butir FROM bank_soal WHERE guru_id = ?",
            [$guruId]
        );
        $stats['total_bank_soal'] = (int) ($bankRow['total_bank'] ?? 0);
        $stats['total_butir_bank'] = (int) ($bankRow['total_butir'] ?? 0);

        $materiRow = Database::fetchOne("SELECT COUNT(*) AS c FROM materi WHERE guru_id = ?", [$guruId]);
        $tugasRow = Database::fetchOne("SELECT COUNT(*) AS c FROM tugas WHERE guru_id = ?", [$guruId]);
        $tugasBelumNilaiRow = Database::fetchOne(
            "SELECT COUNT(*) AS c FROM tugas_siswa ts INNER JOIN tugas t ON t.kode = ts.kode WHERE t.guru_id = ? AND ts.date_send IS NOT NULL AND ts.nilai IS NULL",
            [$guruId]
        );
        $essayBelumNilaiRow = Database::fetchOne(
            "SELECT COUNT(*) AS c FROM essay_siswa es INNER JOIN ujian u ON u.kode = es.kode WHERE u.guru_id = ? AND es.jawaban IS NOT NULL AND es.nilai IS NULL",
            [$guruId]
        );

        $stats['total_materi'] = (int) ($materiRow['c'] ?? 0);
        $stats['total_tugas'] = (int) ($tugasRow['c'] ?? 0);
        $stats['tugas_belum_dinilai'] = (int) ($tugasBelumNilaiRow['c'] ?? 0);
        $stats['essay_belum_dinilai'] = (int) ($essayBelumNilaiRow['c'] ?? 0);

        $bankSoalList = BanksoalModel::where('guru_id', $guruId)->orderBy('id', 'desc')->limit(5)->get();

        return view('guru.dashboard', [
            'title' => 'Dashboard Guru',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/dashboard/dash_1.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/dashboard/dash_2.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/elements/infobox.css" rel="stylesheet" type="text/css" />
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/assets/js/dashboard/dash_1.js"></script>
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
            ',
            'menu' => [
                'menu' => 'dashboard',
                'expanded' => 'dashboard',
            ],
            'guru' => Guru::firstWhere('id', $guruId),
            'guru_kelas' => Gurukelas::where('guru_id', $guruId)->get(),
            'guru_mapel' => Gurumapel::where('guru_id', $guruId)->get(),
            'stats' => $stats,
            'ujian_list' => $ujianList,
            'bank_soal_list' => $bankSoalList,
        ]);
    }

    public function profile()
    {
        return view('guru.profile', [
            'title' => 'My Profile',
            'plugin' => '
                <link href="' . url('assets/cbt') . '/assets/css/users/user-profile.css" rel="stylesheet" type="text/css" />
            ',
            'menu' => [
                'menu' => 'profile',
                'expanded' => 'profile',
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
        ]);
    }

    public function edit_profile(Guru $guru, Request $request)
    {
        $validatedData = $request->validate([
            'nama_guru' => 'required|max:255',
            'avatar' => 'image|file|max:1024',
        ]);

        $avatarFile = $request->file('avatar');
        if ($avatarFile instanceof UploadedFile) {
            if ($request->gambar_lama && $request->gambar_lama !== 'default.png') {
                delete_public_file('assets/user-profile/' . $request->gambar_lama);
            }
            $validatedData['avatar'] = str_replace('assets/user-profile/', '', $avatarFile->store('assets/user-profile'));
        }

        Guru::where('id', $guru->id)->update($validatedData);
        return redirect('/guru/profile')->with('pesan', swal_msg('Success!', 'profile updated!', 'success'));
    }

    public function edit_password(Request $request, Guru $guru)
    {
        if (Hash::check((string) $request->current_password, $guru->password)) {
            Guru::where('id', $guru->id)->update([
                'password' => bcrypt((string) $request->password),
            ]);
            return redirect('/guru/profile')->with('pesan', swal_msg('Success!', 'password updated!', 'success'));
        }

        return redirect('/guru/profile')->with('pesan', swal_msg('Error!', 'current password salah!', 'error'));
    }
}
