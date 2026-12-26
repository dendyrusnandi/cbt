<?php

class AdminController
{
    public function index()
    {
        $now = date('Y-m-d\TH:i');

        $ujianList = Database::fetchAll(
            "SELECT u.*, g.nama_guru, k.nama_kelas, m.nama_mapel,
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
             LEFT JOIN guru g ON g.id = u.guru_id
             LEFT JOIN kelas k ON k.id = u.kelas_id
             LEFT JOIN mapel m ON m.id = u.mapel_id
             ORDER BY u.id DESC",
            [$now, $now]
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

        $bankRow = Database::fetchOne("SELECT COUNT(*) AS total_bank, COALESCE(SUM(total_soal), 0) AS total_butir FROM bank_soal");
        $materiRow = Database::fetchOne("SELECT COUNT(*) AS c FROM materi");
        $tugasRow = Database::fetchOne("SELECT COUNT(*) AS c FROM tugas");
        $relasiKelasRow = Database::fetchOne("SELECT COUNT(*) AS c FROM gurukelas");
        $relasiMapelRow = Database::fetchOne("SELECT COUNT(*) AS c FROM gurumapel");

        $stats['total_bank_soal'] = (int) ($bankRow['total_bank'] ?? 0);
        $stats['total_butir_bank'] = (int) ($bankRow['total_butir'] ?? 0);
        $stats['total_materi'] = (int) ($materiRow['c'] ?? 0);
        $stats['total_tugas'] = (int) ($tugasRow['c'] ?? 0);
        $stats['total_relasi'] = (int) ($relasiKelasRow['c'] ?? 0) + (int) ($relasiMapelRow['c'] ?? 0);

        $kelasSummary = Database::fetchAll(
            "SELECT k.id, k.nama_kelas,
                (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id) AS jumlah_siswa,
                (SELECT COUNT(*) FROM ujian u WHERE u.kelas_id = k.id) AS jumlah_ujian
             FROM kelas k ORDER BY k.nama_kelas ASC"
        );

        return view('admin.dashboard', [
            'title' => 'Dashboard Admin',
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
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'guru' => Guru::all(),
            'siswa' => Siswa::all(),
            'kelas' => Kelas::all(),
            'mapel' => Mapel::all(),
            'stats' => $stats,
            'ujian_list' => $ujianList,
            'kelas_summary' => $kelasSummary,
        ]);
    }

    public function profile()
    {
        return view('admin.profile-settings', [
            'title' => 'Profile and Settings',
            'plugin' => '
                <link href="' . url('assets/cbt') . '/assets/css/users/user-profile.css" rel="stylesheet" type="text/css" />
                <link rel="stylesheet" type="text/css" href="' . url('assets/cbt') . '/assets/css/forms/theme-checkbox-radio.css">
            ',
            'menu' => [
                'menu' => 'profile',
                'expanded' => 'profile',
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'email_settings' => EmailSettings::first(),
            'ai_settings' => GeminiAiService::getSettings(),
        ]);
    }

    public function edit_profile(Request $request, Admin $admin)
    {
        $validatedData = $request->validate([
            'nama_admin' => 'required|max:255',
            'avatar' => 'image|file|max:1024',
        ]);

        $avatarFile = $request->file('avatar');
        if ($avatarFile instanceof UploadedFile) {
            if ($request->gambar_lama && $request->gambar_lama !== 'default.png') {
                delete_public_file('assets/user-profile/' . $request->gambar_lama);
            }
            $validatedData['avatar'] = str_replace('assets/user-profile/', '', $avatarFile->store('assets/user-profile'));
        }

        Admin::where('id', $admin->id)->update($validatedData);

        return redirect('/admin/profile')->with('pesan', swal_msg('Success!', 'profile updated!', 'success'));
    }

    public function edit_password(Request $request, Admin $admin)
    {
        if (Hash::check((string) $request->current_password, $admin->password)) {
            Admin::where('id', $admin->id)->update([
                'password' => bcrypt((string) $request->password),
            ]);
            return redirect('/admin/profile')->with('pesan', swal_msg('Success!', 'password updated!', 'success'));
        }

        return redirect('/admin/profile')->with('pesan', swal_msg('Error!', 'current password salah!', 'error'));
    }

    public function smtp_email(Request $request, $id)
    {
        EmailSettings::where('id', $id)->update([
            'notif_akun' => $request->notif_akun ?? 0,
            'notif_materi' => $request->notif_materi ?? 0,
            'notif_tugas' => $request->notif_tugas ?? 0,
            'notif_ujian' => $request->notif_ujian ?? 0,
        ]);

        return redirect('/admin/profile')->with('pesan', swal_msg('Success!', 'pengaturan email di ubah!', 'success'));
    }

    // ==================== SISWA ====================

    public function siswa()
    {
        return view('admin.siswa.index', [
            'title' => 'Data Siswa',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'master',
                'expanded' => 'master',
                'collapse' => 'master',
                'sub' => 'siswa',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'siswa' => Siswa::all(),
            'kelas' => Kelas::all(),
        ]);
    }

    public function tambah_siswa_(Request $request)
    {
        $email_settings = EmailSettings::first();
        $niss = (array) $request->get('nis');

        $siswa = [];
        $seenNis = [];
        $seenEmail = [];
        $index = 0;

        foreach ($niss as $nis) {
            $email = $request['email'][$index] ?? '';
            if (in_array($nis, $seenNis, true)) {
                return redirect('/admin/siswa')->with('pesan', swal_msg('Error!', 'Duplicate data NIS detected!', 'error'));
            }
            if (in_array($email, $seenEmail, true)) {
                return redirect('/admin/siswa')->with('pesan', swal_msg('Error!', 'Duplicate data Email detected!', 'error'));
            }
            $seenNis[] = $nis;
            $seenEmail[] = $email;

            $siswa[] = [
                'nis' => $nis,
                'nama_siswa' => $request['nama_siswa'][$index] ?? '',
                'gender' => $request['gender'][$index] ?? '',
                'kelas_id' => $request['kelas_id'][$index] ?? 0,
                'email' => $email,
                'password' => bcrypt((string) $nis),
                'avatar' => 'default.png',
                'role' => 3,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $index++;
        }

        try {
            if (!empty($siswa)) {
                Siswa::insert($siswa);
            }
            if ($email_settings && $email_settings->notif_akun == '1') {
                foreach ($siswa as $s) {
                    MailHelper::send($s['email'], 'Informasi Akun CBT', "Halo {$s['nama_siswa']}, Email: {$s['email']}, Password: {$s['nis']}");
                }
            }
            return redirect('/admin/siswa')->with('pesan', swal_msg('Berhasil!', 'data siswa di simpan!', 'success'));
        } catch (Throwable $e) {
            $msg = str_replace('\'', '`', $e->getMessage());
            return redirect('/admin/siswa')->with('pesan', swal_msg('Error!', $msg, 'error'));
        }
    }

    public function edit_siswa(Request $request)
    {
        $siswa = Siswa::firstWhere('nis', $request->nis);
        echo json_encode($siswa);
    }

    public function edit_siswa_(Request $request)
    {
        $siswa = Siswa::firstWhere('id', $request->input('id'));
        $rules = [
            'nama_siswa' => 'required',
            'gender' => 'required',
            'kelas_id' => 'required',
            'is_active' => 'required',
        ];
        if ($request->input('email') != $siswa->email) {
            $rules['email'] = 'required|email|unique:siswa';
        }
        $validate = $request->validate($rules);

        Siswa::where('id', $request->input('id'))->update($validate);
        return redirect('/admin/siswa')->with('pesan', swal_msg('Berhasil!', 'data siswa di edit!', 'success'));
    }

    public function impor_siswa()
    {
        return download_response(WEB_ROOT . '/assets/file-excel/siswa.xlsx', 'siswa.xlsx');
    }

    public function impor_siswa_(Request $request)
    {
        $email_settings = EmailSettings::first();
        $file = $request->file('file');
        if (!$file instanceof UploadedFile) {
            return redirect('/admin/siswa')->with('pesan', swal_msg('Error!', 'File excel belum dipilih', 'error'));
        }

        try {
            $rows = ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName());
            if (empty($rows)) {
                return redirect('/admin/siswa')->with('pesan', swal_msg('Info!', 'tidak ada data di dalam file yang di upload', 'info'));
            }
            $insert = [];
            $now = date('Y-m-d H:i:s');
            foreach ($rows as $row) {
                $nis = trim((string) ($row['nis'] ?? ''));
                if ($nis === '') continue;
                $insert[] = [
                    'nis' => $nis,
                    'nama_siswa' => trim((string) ($row['nama_siswa'] ?? '')),
                    'gender' => trim((string) ($row['gender'] ?? '')),
                    'kelas_id' => (int) ($row['kelas_id'] ?? 0),
                    'email' => trim((string) ($row['email'] ?? '')),
                    'password' => bcrypt($nis),
                    'avatar' => 'default.png',
                    'role' => 3,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            if (!empty($insert)) {
                Siswa::insert($insert);
                if ($email_settings && $email_settings->notif_akun == '1') {
                    foreach ($insert as $s) {
                        MailHelper::send($s['email'], 'Informasi Akun CBT', "Halo {$s['nama_siswa']}, Email: {$s['email']}, Password: {$s['nis']}");
                    }
                }
            }
            return redirect('/admin/siswa')->with('pesan', swal_msg('Berhasil!', 'import data siswa berhasil!', 'success'));
        } catch (Throwable $e) {
            return redirect('/admin/siswa')->with('pesan', swal_msg('Error!', $e->getMessage(), 'error'));
        }
    }

    public function hapus_siswa(Siswa $siswa)
    {
        WaktuUjian::where('siswa_id', $siswa->id)->delete();
        Userchat::where('email', $siswa->email)->delete();
        TugasSiswa::where('siswa_id', $siswa->id)->delete();
        PgSiswa::where('siswa_id', $siswa->id)->delete();
        EssaySiswa::where('siswa_id', $siswa->id)->delete();
        Notifikasi::where('siswa_id', $siswa->id)->delete();
        Siswa::destroy($siswa->id);

        return redirect('/admin/siswa')->with('pesan', swal_msg('Berhasil!', 'data siswa berhasil di hapus!', 'success'));
    }

    public function ekspor_siswa()
    {
        $siswaList = Siswa::all();
        $rows = [];
        $no = 1;
        foreach ($siswaList as $s) {
            $rows[] = [
                $no++,
                $s->nis,
                $s->nama_siswa,
                $s->gender,
                $s->kelas ? $s->kelas->nama_kelas : '-',
                $s->email,
            ];
        }
        ExcelHelper::downloadXlsx('data-siswa.xlsx', ['No', 'NIS', 'Nama Siswa', 'Gender', 'Kelas', 'Email'], $rows, false);
    }

    // ==================== GURU ====================

    public function guru()
    {
        return view('admin.guru.index', [
            'title' => 'Data Guru',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'master',
                'expanded' => 'master',
                'collapse' => 'master',
                'sub' => 'guru',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'guru' => Guru::all(),
        ]);
    }

    public function tambah_guru_(Request $request)
    {
        $email_settings = EmailSettings::first();
        $emails = (array) $request->get('email');

        $guru = [];
        $seenEmail = [];
        $index = 0;

        foreach ($emails as $email) {
            if (in_array($email, $seenEmail, true)) {
                return redirect('/admin/guru')->with('pesan', swal_msg('Error!', 'Duplicate data email detected!', 'error'));
            }
            $seenEmail[] = $email;
            $now = date('Y-m-d H:i:s');
            $guru[] = [
                'nama_guru' => $request['nama_guru'][$index] ?? '',
                'gender' => $request['gender'][$index] ?? '',
                'email' => $email,
                'password' => bcrypt('123'),
                'avatar' => 'default.png',
                'role' => 2,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $index++;
        }

        try {
            if (!empty($guru)) Guru::insert($guru);
            if ($email_settings && $email_settings->notif_akun == '1') {
                foreach ($guru as $g) {
                    MailHelper::send($g['email'], 'Informasi Akun CBT', "Halo {$g['nama_guru']}, Email: {$g['email']}, Password: 123");
                }
            }
            return redirect('/admin/guru')->with('pesan', swal_msg('Berhasil!', 'data guru di simpan!', 'success'));
        } catch (Throwable $e) {
            return redirect('/admin/guru')->with('pesan', swal_msg('Error!', $e->getMessage(), 'error'));
        }
    }

    public function edit_guru(Request $request)
    {
        $guru = Guru::firstWhere('id', $request->id_guru);
        echo json_encode($guru);
    }

    public function edit_guru_(Request $request)
    {
        $guru = Guru::firstWhere('id', $request->input('id'));
        $rules = [
            'nama_guru' => 'required',
            'gender' => 'required',
            'is_active' => 'required',
        ];
        if ($request->input('email') != $guru->email) {
            $rules['email'] = 'required|email|unique:guru';
        }
        $validate = $request->validate($rules);

        Guru::where('id', $request->input('id'))->update($validate);
        return redirect('/admin/guru')->with('pesan', swal_msg('Berhasil!', 'data guru di edit!', 'success'));
    }

    public function impor_guru()
    {
        return download_response(WEB_ROOT . '/assets/file-excel/guru.xlsx', 'guru.xlsx');
    }

    public function impor_guru_(Request $request)
    {
        $email_settings = EmailSettings::first();
        $file = $request->file('file');
        if (!$file instanceof UploadedFile) {
            return redirect('/admin/guru')->with('pesan', swal_msg('Error!', 'File excel belum dipilih', 'error'));
        }

        try {
            $rows = ExcelHelper::readAssoc($file->getPathname(), $file->getClientOriginalName());
            if (empty($rows)) {
                return redirect('/admin/guru')->with('pesan', swal_msg('Info!', 'tidak ada data di dalam file yang di upload', 'info'));
            }
            $insert = [];
            $now = date('Y-m-d H:i:s');
            foreach ($rows as $row) {
                $email = trim((string) ($row['email'] ?? ''));
                if ($email === '') continue;
                $insert[] = [
                    'nama_guru' => trim((string) ($row['nama_guru'] ?? '')),
                    'gender' => trim((string) ($row['gender'] ?? '')),
                    'email' => $email,
                    'password' => bcrypt('123'),
                    'avatar' => 'default.png',
                    'role' => 2,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            if (!empty($insert)) {
                Guru::insert($insert);
                if ($email_settings && $email_settings->notif_akun == '1') {
                    foreach ($insert as $g) {
                        MailHelper::send($g['email'], 'Informasi Akun CBT', "Halo {$g['nama_guru']}, Email: {$g['email']}, Password: 123");
                    }
                }
            }
            return redirect('/admin/guru')->with('pesan', swal_msg('Berhasil!', 'import data guru berhasil!', 'success'));
        } catch (Throwable $e) {
            return redirect('/admin/guru')->with('pesan', swal_msg('Error!', $e->getMessage(), 'error'));
        }
    }

    public function hapus_guru(Guru $guru)
    {
        Gurukelas::where('guru_id', $guru->id)->delete();
        Gurumapel::where('guru_id', $guru->id)->delete();

        foreach (Materi::where('guru_id', $guru->id)->get() as $m) {
            Notifikasi::where('kode', $m->kode)->delete();
            Userchat::where('key', $m->kode)->delete();
            FileModel::where('kode', $m->kode)->delete();
        }
        Materi::where('guru_id', $guru->id)->delete();

        foreach (Tugas::where('guru_id', $guru->id)->get() as $t) {
            TugasSiswa::where('kode', $t->kode)->delete();
            Userchat::where('key', $t->kode)->delete();
            FileModel::where('kode', $t->kode)->delete();
        }
        Tugas::where('guru_id', $guru->id)->delete();

        foreach (Ujian::where('guru_id', $guru->id)->get() as $u) {
            DetailUjian::where('kode', $u->kode)->delete();
            PgSiswa::where('kode', $u->kode)->delete();
            DetailEssay::where('kode', $u->kode)->delete();
            EssaySiswa::where('kode', $u->kode)->delete();
            WaktuUjian::where('kode', $u->kode)->delete();
        }
        Ujian::where('guru_id', $guru->id)->delete();

        Guru::destroy($guru->id);
        return redirect('/admin/guru')->with('pesan', swal_msg('Berhasil!', 'data guru berhasil di hapus!', 'success'));
    }

    public function ekspor_guru()
    {
        $guruList = Guru::all();
        $rows = [];
        $no = 1;
        foreach ($guruList as $g) {
            $rows[] = [$no++, $g->nama_guru, $g->gender, $g->email];
        }
        ExcelHelper::downloadXlsx('data-guru.xlsx', ['No', 'Nama guru', 'Gender', 'Email'], $rows, false);
    }

    // ==================== KELAS ====================

    public function kelas()
    {
        return view('admin.kelas.index', [
            'title' => 'Data kelas',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'kelas',
                'expanded' => 'kelas',
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'kelas' => Kelas::all(),
        ]);
    }

    public function tambah_kelas(Request $request)
    {
        $data = [];
        foreach ((array) $request->get('nama_kelas') as $k) {
            $data[] = ['nama_kelas' => $k];
        }
        if (!empty($data)) Kelas::insert($data);
        return redirect('/admin/kelas')->with('pesan', swal_msg('Berhasil!', 'data kelas di simpan!', 'success'));
    }

    public function edit_kelas(Request $request)
    {
        $validate = $request->validate(['nama_kelas' => 'required']);
        Kelas::where('id', $request->input('id'))->update($validate);
        return redirect('/admin/kelas')->with('pesan', swal_msg('Berhasil!', 'data kelas di edit!', 'success'));
    }

    public function hapus_kelas(Kelas $kelas)
    {
        Siswa::where('kelas_id', $kelas->id)->delete();

        foreach (Materi::where('kelas_id', $kelas->id)->get() as $m) {
            Notifikasi::where('kode', $m->kode)->delete();
            Userchat::where('key', $m->kode)->delete();
            FileModel::where('kode', $m->kode)->delete();
        }
        Materi::where('kelas_id', $kelas->id)->delete();

        foreach (Tugas::where('kelas_id', $kelas->id)->get() as $t) {
            TugasSiswa::where('kode', $t->kode)->delete();
            Userchat::where('key', $t->kode)->delete();
            FileModel::where('kode', $t->kode)->delete();
        }
        Tugas::where('kelas_id', $kelas->id)->delete();

        foreach (Ujian::where('kelas_id', $kelas->id)->get() as $u) {
            DetailUjian::where('kode', $u->kode)->delete();
            PgSiswa::where('kode', $u->kode)->delete();
            DetailEssay::where('kode', $u->kode)->delete();
            EssaySiswa::where('kode', $u->kode)->delete();
            WaktuUjian::where('kode', $u->kode)->delete();
        }
        Ujian::where('kelas_id', $kelas->id)->delete();
        Gurukelas::where('kelas_id', $kelas->id)->delete();

        Kelas::destroy($kelas->id);
        return redirect('/admin/kelas')->with('pesan', swal_msg('Berhasil!', 'data kelas berhasil di hapus!', 'success'));
    }

    // ==================== MAPEL ====================

    public function mapel()
    {
        return view('admin.mapel.index', [
            'title' => 'Data Mapel',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'mapel',
                'expanded' => 'mapel',
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'mapel' => Mapel::all(),
        ]);
    }

    public function tambah_mapel(Request $request)
    {
        $data = [];
        foreach ((array) $request->get('nama_mapel') as $m) {
            $data[] = ['nama_mapel' => $m];
        }
        if (!empty($data)) Mapel::insert($data);
        return redirect('/admin/mapel')->with('pesan', swal_msg('Berhasil!', 'data mapel di simpan!', 'success'));
    }

    public function edit_mapel(Request $request)
    {
        $validate = $request->validate(['nama_mapel' => 'required']);
        Mapel::where('id', $request->input('id'))->update($validate);
        return redirect('/admin/mapel')->with('pesan', swal_msg('Berhasil!', 'data mapel di edit!', 'success'));
    }

    public function hapus_mapel(Mapel $mapel)
    {
        foreach (Materi::where('mapel_id', $mapel->id)->get() as $m) {
            Notifikasi::where('kode', $m->kode)->delete();
            Userchat::where('key', $m->kode)->delete();
            FileModel::where('kode', $m->kode)->delete();
        }
        Materi::where('mapel_id', $mapel->id)->delete();

        foreach (Tugas::where('mapel_id', $mapel->id)->get() as $t) {
            TugasSiswa::where('kode', $t->kode)->delete();
            Userchat::where('key', $t->kode)->delete();
            FileModel::where('kode', $t->kode)->delete();
        }
        Tugas::where('mapel_id', $mapel->id)->delete();

        foreach (Ujian::where('mapel_id', $mapel->id)->get() as $u) {
            DetailUjian::where('kode', $u->kode)->delete();
            PgSiswa::where('kode', $u->kode)->delete();
            DetailEssay::where('kode', $u->kode)->delete();
            EssaySiswa::where('kode', $u->kode)->delete();
            WaktuUjian::where('kode', $u->kode)->delete();
        }
        Ujian::where('mapel_id', $mapel->id)->delete();
        Gurumapel::where('mapel_id', $mapel->id)->delete();

        Mapel::destroy($mapel->id);
        return redirect('/admin/mapel')->with('pesan', swal_msg('Berhasil!', 'data mapel berhasil di hapus!', 'success'));
    }

    // ==================== RELASI ====================

    public function relasi()
    {
        return view('admin.guru.relasi-index', [
            'title' => 'Data Relasi',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'relasi',
                'expanded' => 'relasi',
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'guru' => Guru::all(),
        ]);
    }

    public function relasi_guru(Guru $guru)
    {
        return view('admin.guru.relasi-guru', [
            'title' => 'Data Relasi',
            'plugin' => '',
            'menu' => [
                'menu' => 'relasi',
                'expanded' => 'relasi',
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'guru' => $guru,
            'mapel' => Mapel::all(),
            'kelas' => Kelas::all(),
        ]);
    }

    public function guru_kelas(Request $request)
    {
        $where = [
            'guru_id' => $request->id_guru,
            'kelas_id' => $request->id_kelas,
        ];
        if (count(Gurukelas::where($where)->get()) > 0) {
            Gurukelas::where($where)->delete();
        } else {
            Gurukelas::insert($where);
        }
    }

    public function guru_mapel(Request $request)
    {
        $where = [
            'guru_id' => $request->id_guru,
            'mapel_id' => $request->id_mapel,
        ];
        if (count(Gurumapel::where($where)->get()) > 0) {
            Gurumapel::where($where)->delete();
        } else {
            Gurumapel::insert($where);
        }
    }

    // ==================== UJIAN ====================

    public function ujian()
    {
        return view('admin.ujian.index', [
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
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'ujian' => Ujian::all(),
        ]);
    }

    public function show_ujian(Ujian $ujian)
    {
        preload_ujian_full($ujian);
        return view('admin.ujian.show', [
            'title' => 'Detail Ujian',
            'plugin' => '
                <link href="' . url('/assets') . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets') . '/ew/js/examwizard.js"></script>
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'ujian' => $ujian,
        ]);
    }

    public function show_ujian_essay(Ujian $ujian)
    {
        preload_ujian_full($ujian);
        return view('admin.ujian.show-essay', [
            'title' => 'Detail Ujian Subjektif',
            'plugin' => '
                <link href="' . url('/assets') . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets') . '/ew/js/examwizard.js"></script>
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'collapse' => '',
                'sub' => '',
            ],
            'admin' => Admin::firstWhere('id', session()->get('id')),
            'ujian' => $ujian,
        ]);
    }

    public function edit_soal_pg(Request $request, $id)
    {
        DetailUjian::where('id', $id)->update([
            'soal' => $request->soal,
            'pg_1' => 'A. ' . $request->pg_1,
            'pg_2' => 'B. ' . $request->pg_2,
            'pg_3' => 'C. ' . $request->pg_3,
            'pg_4' => 'D. ' . $request->pg_4,
            'pg_5' => 'E. ' . $request->pg_5,
            'jawaban' => strtoupper(trim((string) $request->jawaban)),
        ]);

        return json_response(['status' => 'ok']);
    }

    public function edit_soal_essay(Request $request, $id)
    {
        DetailEssay::where('id', $id)->update([
            'soal' => $request->soal,
            'kunci_jawaban' => $request->kunci_jawaban,
            'bobot' => $request->bobot ?? 10,
        ]);

        return json_response(['status' => 'ok']);
    }

    public function hapus_ujian(Ujian $ujian)
    {
        WaktuUjian::where('kode', $ujian->kode)->delete();

        if (in_array((int) $ujian->jenis, [0, 11, 12, 13, 14], true)) {
            DetailUjian::where('kode', $ujian->kode)->delete();
            PgSiswa::where('kode', $ujian->kode)->delete();
        } else {
            DetailEssay::where('kode', $ujian->kode)->delete();
            EssaySiswa::where('kode', $ujian->kode)->delete();
        }

        Ujian::destroy($ujian->id);

        return redirect('/admin/ujian')->with('pesan', swal_msg('Berhasil!', 'ujian berhasil di hapus!', 'success'));
    }

    public function ujian_reset($kode, $siswa_id)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        WaktuUjian::where('kode', $kode)->where('siswa_id', $siswa_id)->update([
            'waktu_berakhir' => null,
            'selesai' => null,
            'last_activity' => null,
            'pelanggaran_count' => 0,
        ]);
        ProctorLog::where('kode', $kode)->where('siswa_id', $siswa_id)->delete();
        if ((int) $ujian->jenis === 1) {
            EssaySiswa::where('kode', $kode)->where('siswa_id', $siswa_id)->delete();
            return redirect('/admin/ujian_essay/' . $kode)->with('pesan', swal_msg('Success!', 'ujian siswa di reset!', 'success'));
        }
        PgSiswa::where('kode', $kode)->where('siswa_id', $siswa_id)->delete();
        return redirect('/admin/ujian/' . $kode)->with('pesan', swal_msg('Success!', 'ujian siswa di reset!', 'success'));
    }

    public function ujian_reset_all($kode)
    {
        $ujian = Ujian::firstWhere('kode', $kode);
        WaktuUjian::where('kode', $kode)->update([
            'waktu_berakhir' => null,
            'selesai' => null,
            'last_activity' => null,
            'pelanggaran_count' => 0,
        ]);
        ProctorLog::where('kode', $kode)->delete();
        if ((int) $ujian->jenis === 1) {
            EssaySiswa::where('kode', $kode)->delete();
            return redirect('/admin/ujian_essay/' . $kode)->with('pesan', swal_msg('Success!', 'ujian semua siswa di reset!', 'success'));
        }
        PgSiswa::where('kode', $kode)->delete();
        return redirect('/admin/ujian/' . $kode)->with('pesan', swal_msg('Success!', 'ujian semua siswa di reset!', 'success'));
    }
}
