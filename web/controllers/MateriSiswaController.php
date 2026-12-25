<?php

class MateriSiswaController
{
    public function index()
    {
        $siswaId = session()->get('id');
        $siswa = Siswa::firstWhere('id', $siswaId);

        return view('siswa.materi.index', [
            'title' => 'Data Materi',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'materi',
                'expanded' => 'materi',
                'hide_materi' => SiswaController::hasOngoingUjian($siswaId),
            ],
            'siswa' => $siswa,
            'materi' => Materi::where('kelas_id', $siswa->kelas_id)->get(),
            'notif_tugas' => TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get(),
            'notif_materi' => Notifikasi::where('siswa_id', $siswaId)->get(),
            'notif_ujian' => WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get(),
        ]);
    }

    public function show(Materi $materi)
    {
        $siswaId = session()->get('id');
        Notifikasi::where('siswa_id', $siswaId)->where('kode', $materi->kode)->delete();

        return view('siswa.materi.show', [
            'title' => 'Lihat Materi',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-media_object.css" rel="stylesheet" type="text/css" />
            ',
            'menu' => [
                'menu' => 'materi',
                'expanded' => 'materi',
                'hide_materi' => SiswaController::hasOngoingUjian($siswaId),
            ],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'materi' => $materi,
            'files' => FileModel::where('kode', $materi->kode)->get(),
            'notif_tugas' => TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get(),
            'notif_materi' => Notifikasi::where('siswa_id', $siswaId)->get(),
            'notif_ujian' => WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get(),
        ]);
    }
}
