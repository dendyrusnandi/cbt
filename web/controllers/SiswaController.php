<?php

class SiswaController
{
    public static function hasOngoingUjian($siswaId): bool
    {
        $row = Database::fetchOne(
            'SELECT 1 FROM `waktu_ujian` WHERE `siswa_id` = ? AND `waktu_berakhir` IS NOT NULL AND `selesai` IS NULL LIMIT 1',
            [$siswaId]
        );
        return $row !== null;
    }

    public function waktu_ujian_berakhir(Request $request)
    {
        $kode = $request->input('kode');
        if ($kode && session()->get('id')) {
            WaktuUjian::where('siswa_id', session()->get('id'))
                ->where('kode', $kode)
                ->update(['selesai' => 1]);
        }
        return json_response(['message' => 'Waktu ujian telah diakhiri.']);
    }

    public function index()
    {
        $siswaId = session()->get('id');
        $siswa = Siswa::firstWhere('id', $siswaId);
        $notifTugas = TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get();
        $notifMateri = Notifikasi::where('siswa_id', $siswaId)->get();
        $notifUjian = WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get();

        // Preload navbar notification relations to eliminate N+1 queries
        $materis = Model::preloadRelation($notifMateri, 'materi', Materi::class, 'kode', 'kode');
        Model::preloadRelation($materis, 'mapel', Mapel::class, 'mapel_id', 'id');
        $tugass = Model::preloadRelation($notifTugas, 'tugas', Tugas::class, 'kode', 'kode');
        Model::preloadRelation($tugass, 'mapel', Mapel::class, 'mapel_id', 'id');
        $ujians = Model::preloadRelation($notifUjian, 'ujian', Ujian::class, 'kode', 'kode');
        Model::preloadRelation($ujians, 'mapel', Mapel::class, 'mapel_id', 'id');

        $hasOngoing = false;
        foreach ($notifUjian as $nu) {
            if ($nu->waktu_berakhir !== null) {
                $hasOngoing = true;
                break;
            }
        }

        return view('siswa.dashboard', [
            'title' => 'Dashboard Siswa',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/dashboard/dash_1.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/dashboard/dash_2.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/elements/infobox.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/assets/js/dashboard/dash_1.js"></script>
            ',
            'menu' => [
                'menu' => 'dashboard',
                'expanded' => 'dashboard',
                'hide_materi' => $hasOngoing,
            ],
            'siswa' => $siswa,
            'materi' => Materi::where('kelas_id', $siswa->kelas_id)->get(),
            'tugas' => TugasSiswa::where('siswa_id', $siswaId)->get(),
            'notif_tugas' => $notifTugas,
            'notif_materi' => $notifMateri,
            'notif_ujian' => $notifUjian,
        ]);
    }

    public function profile()
    {
        $siswaId = session()->get('id');

        return view('siswa.profile', [
            'title' => 'My Profile',
            'plugin' => '
                <link href="' . url('assets/cbt') . '/assets/css/users/user-profile.css" rel="stylesheet" type="text/css" />
            ',
            'menu' => [
                'menu' => 'profile',
                'expanded' => 'profile',
                'hide_materi' => self::hasOngoingUjian($siswaId),
            ],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'notif_tugas' => TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get(),
            'notif_materi' => Notifikasi::where('siswa_id', $siswaId)->get(),
            'notif_ujian' => WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get(),
        ]);
    }

    public function edit_profile(Siswa $siswa, Request $request)
    {
        $validatedData = $request->validate([
            'nama_siswa' => 'required|max:255',
            'avatar' => 'image|file|max:1024',
        ]);

        $avatarFile = $request->file('avatar');
        if ($avatarFile instanceof UploadedFile) {
            if ($request->gambar_lama && $request->gambar_lama !== 'default.png') {
                delete_public_file('assets/user-profile/' . $request->gambar_lama);
            }
            $validatedData['avatar'] = str_replace('assets/user-profile/', '', $avatarFile->store('assets/user-profile'));
        }

        Siswa::where('id', $siswa->id)->update($validatedData);
        return redirect('/siswa/profile')->with('pesan', swal_msg('Success!', 'profile updated!', 'success'));
    }

    public function edit_password(Request $request, Siswa $siswa)
    {
        if (Hash::check((string) $request->current_password, $siswa->password)) {
            Siswa::where('id', $siswa->id)->update([
                'password' => bcrypt((string) $request->password),
            ]);
            return redirect('/siswa/profile')->with('pesan', swal_msg('Success!', 'password updated!', 'success'));
        }

        return redirect('/siswa/profile')->with('pesan', swal_msg('Error!', 'current password salah!', 'error'));
    }
}
