<?php

class TugasSiswaController
{
    public function index()
    {
        $siswaId = session()->get('id');
        $siswa = Siswa::firstWhere('id', $siswaId);

        return view('siswa.tugas.index', [
            'title' => 'Data Tugas',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'tugas',
                'expanded' => 'tugas',
                'hide_materi' => SiswaController::hasOngoingUjian($siswaId),
            ],
            'siswa' => $siswa,
            'tugas' => Tugas::where('kelas_id', $siswa->kelas_id)->get(),
            'notif_tugas' => TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get(),
            'notif_materi' => Notifikasi::where('siswa_id', $siswaId)->get(),
            'notif_ujian' => WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get(),
        ]);
    }

    public function show(Tugas $tuga)
    {
        $siswaId = session()->get('id');
        $tugas_siswa = TugasSiswa::where('kode', $tuga->kode)->where('siswa_id', $siswaId)->first();
        $file_siswa = $tugas_siswa ? FileModel::where('kode', $tugas_siswa->file)->get() : null;

        return view('siswa.tugas.show', [
            'title' => 'Lihat Tugas',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-media_object.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
            ',
            'menu' => [
                'menu' => 'tugas',
                'expanded' => 'tugas',
                'hide_materi' => SiswaController::hasOngoingUjian($siswaId),
            ],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'tugas' => $tuga,
            'tugas_siswa' => $tugas_siswa,
            'files' => FileModel::where('kode', $tuga->kode)->get(),
            'file_siswa' => $file_siswa,
            'notif_tugas' => TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get(),
            'notif_materi' => Notifikasi::where('siswa_id', $siswaId)->get(),
            'notif_ujian' => WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get(),
        ]);
    }

    public function edit(Tugas $tuga)
    {
        $siswaId = session()->get('id');
        $tugas_siswa = TugasSiswa::where('kode', $tuga->kode)->where('siswa_id', $siswaId)->first();

        return view('siswa.tugas.edit', [
            'title' => 'Kerjakan Tugas',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-media_object.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
            ',
            'menu' => [
                'menu' => 'tugas',
                'expanded' => 'tugas',
                'hide_materi' => SiswaController::hasOngoingUjian($siswaId),
            ],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'tugas_siswa' => $tugas_siswa,
            'file_siswa' => FileModel::where('kode', $tugas_siswa->file)->get(),
            'notif_tugas' => TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get(),
            'notif_materi' => Notifikasi::where('siswa_id', $siswaId)->get(),
            'notif_ujian' => WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get(),
        ]);
    }

    public function update(Request $request, Tugas $tuga)
    {
        $siswaId = session()->get('id');
        $tugas_siswa = TugasSiswa::where('kode', $tuga->kode)->where('siswa_id', $siswaId)->first();

        $kode_file = $tugas_siswa->file ?: Str::random(20);
        $date_send = $tugas_siswa->date_send ?: date('Y-m-d H:i:s');
        $is_telat = $tugas_siswa->is_telat;
        if ($is_telat === null) {
            $is_telat = (strtotime($date_send) > strtotime($tuga->due_date)) ? 1 : 0;
        }

        $uploaded = $request->file('files');
        if ($uploaded) {
            $files = [];
            foreach ((is_array($uploaded) ? $uploaded : [$uploaded]) as $file) {
                $files[] = [
                    'kode' => $kode_file,
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            if (!empty($files)) FileModel::insert($files);
        }

        TugasSiswa::where('id', $tugas_siswa->id)->update([
            'teks' => $request->teks,
            'file' => $kode_file,
            'date_send' => $date_send,
            'is_telat' => $is_telat,
        ]);

        return redirect('/siswa/tugas/' . $tuga->kode)->with('pesan', swal_msg('Success!', 'tugas sudah dikerjakan!', 'success'));
    }

    public function kerjakan(TugasSiswa $tugas_siswa)
    {
        $siswaId = session()->get('id');

        return view('siswa.tugas.kerjakan', [
            'title' => 'Kerjakan Tugas',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-media_object.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
            ',
            'menu' => [
                'menu' => 'tugas',
                'expanded' => 'tugas',
                'hide_materi' => SiswaController::hasOngoingUjian($siswaId),
            ],
            'siswa' => Siswa::firstWhere('id', $siswaId),
            'tugas_siswa' => $tugas_siswa,
            'notif_tugas' => TugasSiswa::where('siswa_id', $siswaId)->where('date_send', null)->get(),
            'notif_materi' => Notifikasi::where('siswa_id', $siswaId)->get(),
            'notif_ujian' => WaktuUjian::where('siswa_id', $siswaId)->where('selesai', null)->get(),
        ]);
    }
}
