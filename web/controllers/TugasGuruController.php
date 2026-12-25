<?php

class TugasGuruController
{
    public function index()
    {
        return view('guru.tugas.index', [
            'title' => 'Data Tugas',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => ['menu' => 'tugas', 'expanded' => 'tugas'],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'tugas' => Tugas::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function create()
    {
        return view('guru.tugas.create', [
            'title' => 'Tambah Tugas',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => ['menu' => 'tugas', 'expanded' => 'tugas'],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'guru_kelas' => Gurukelas::where('guru_id', session()->get('id'))->get(),
            'guru_mapel' => Gurumapel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function store(Request $request)
    {
        $email_settings = EmailSettings::first();
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/guru/tugas/create')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $validateTugas = $request->validate([
            'nama_tugas' => 'required',
            'teks' => 'required',
        ]);
        $validateTugas['kode'] = Str::random(20);
        $validateTugas['guru_id'] = session()->get('id');
        $validateTugas['kelas_id'] = $request->kelas;
        $validateTugas['mapel_id'] = $request->mapel;
        $validateTugas['due_date'] = $request->tgl . ' ' . $request->jam;

        $emails = [];
        $tugas_siswa = [];
        foreach ($siswa as $s) {
            $emails[] = $s->email;
            $tugas_siswa[] = [
                'kode' => $validateTugas['kode'],
                'siswa_id' => $s->id,
            ];
        }

        if ($email_settings && $email_settings->notif_tugas == '1') {
            MailHelper::send($emails, 'Tugas Baru: ' . $request->nama_tugas, 'Tugas baru telah diposting oleh ' . session()->get('nama_guru'));
        }

        $uploaded = $request->file('file_tugas');
        if ($uploaded) {
            $files = [];
            foreach ((is_array($uploaded) ? $uploaded : [$uploaded]) as $file) {
                $files[] = [
                    'kode' => $validateTugas['kode'],
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            if (!empty($files)) FileModel::insert($files);
        }

        Tugas::create($validateTugas);
        if (!empty($tugas_siswa)) TugasSiswa::insert($tugas_siswa);

        return redirect('/guru/tugas')->with('pesan', swal_msg('Success!', 'tugas sudah di posting!', 'success'));
    }

    public function show(Tugas $tuga)
    {
        return view('guru.tugas.show', [
            'title' => 'Lihat Tugas',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-media_object.css" rel="stylesheet" type="text/css" />
            ',
            'menu' => ['menu' => 'tugas', 'expanded' => 'tugas'],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'tugas' => $tuga,
            'tugas_siswa' => TugasSiswa::where('kode', $tuga->kode)->get(),
            'files' => FileModel::where('kode', $tuga->kode)->get(),
        ]);
    }

    public function edit(Tugas $tuga)
    {
        return view('guru.tugas.edit', [
            'title' => 'Edit Tugas',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => ['menu' => 'tugas', 'expanded' => 'tugas'],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'tugas' => $tuga,
            'files' => FileModel::where('kode', $tuga->kode)->get(),
            'guru_kelas' => Gurukelas::where('guru_id', session()->get('id'))->get(),
            'guru_mapel' => Gurumapel::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function update(Request $request, Tugas $tuga)
    {
        $validateTugas = $request->validate([
            'nama_tugas' => 'required',
            'teks' => 'required',
        ]);
        $validateTugas['kelas_id'] = $request->kelas;
        $validateTugas['mapel_id'] = $request->mapel;
        $validateTugas['due_date'] = $request->tgl . ' ' . $request->jam;

        $uploaded = $request->file('file_tugas');
        if ($uploaded) {
            $files = [];
            foreach ((is_array($uploaded) ? $uploaded : [$uploaded]) as $file) {
                $files[] = [
                    'kode' => $tuga->kode,
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            if (!empty($files)) FileModel::insert($files);
        }

        Tugas::where('id', $tuga->id)->update($validateTugas);
        return redirect('/guru/tugas')->with('pesan', swal_msg('Success!', 'tugas sudah di edit!', 'success'));
    }

    public function destroy(Tugas $tuga)
    {
        foreach (FileModel::where('kode', $tuga->kode)->get() as $file) {
            delete_public_file('assets/files/' . $file->nama);
        }
        FileModel::where('kode', $tuga->kode)->delete();
        TugasSiswa::where('kode', $tuga->kode)->delete();
        Userchat::where('key', $tuga->kode)->delete();
        Tugas::destroy($tuga->id);

        return redirect('/guru/tugas')->with('pesan', swal_msg('Success!', 'tugas di hapus!', 'success'));
    }

    public function tugas_siswa($id)
    {
        $tugas_siswa = TugasSiswa::firstWhere('id', $id);
        return view('guru.tugas.tugas-siswa', [
            'title' => 'Lihat Tugas',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-media_object.css" rel="stylesheet" type="text/css" />
            ',
            'menu' => ['menu' => 'tugas', 'expanded' => 'tugas'],
            'guru' => $tugas_siswa->tugas->guru,
            'tugas_siswa' => $tugas_siswa,
            'file_siswa' => FileModel::where('kode', $tugas_siswa->file)->get(),
        ]);
    }

    public function nilai_tugas(Request $request, $id, $kode)
    {
        TugasSiswa::where('id', $id)->update([
            'nilai' => $request->nilai,
            'catatan_guru' => $request->catatan_guru,
        ]);

        return redirect('/guru/tugas/' . $kode)->with('pesan', swal_msg('Success!', 'tugas di nilai!', 'success'));
    }

    public function tugas_cetak(Tugas $tugas)
    {
        return view('guru.tugas.cetak-tugas', [
            'tugas' => $tugas,
            'tugas_siswa' => TugasSiswa::where('kode', $tugas->kode)->get(),
        ]);
    }
}
