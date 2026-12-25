<?php

class MateriGuruController
{
    public function index()
    {
        return view('guru.materi.index', [
            'title' => 'Data Materi',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url('/assets/cbt') . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url('/assets/cbt') . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => ['menu' => 'materi', 'expanded' => 'materi'],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'materi' => Materi::where('guru_id', session()->get('id'))->get(),
        ]);
    }

    public function create()
    {
        return view('guru.materi.create', [
            'title' => 'Tambah Materi',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
                <script src="' . url('/assets/cbt') . '/plugins/resumable.js"></script>
            ',
            'menu' => ['menu' => 'materi', 'expanded' => 'materi'],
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
            return redirect('/guru/materi/create')->with('pesan', swal_msg('Error!', 'belum ada siswa di kelas tersebut!', 'error'))->withInput();
        }

        $validateMateri = $request->validate([
            'nama_materi' => 'required',
            'teks' => 'required',
        ]);
        $validateMateri['kode'] = Str::random(20);
        $validateMateri['guru_id'] = session()->get('id');
        $validateMateri['kelas_id'] = $request->kelas;
        $validateMateri['mapel_id'] = $request->mapel;

        $emails = [];
        $notifikasi = [];
        foreach ($siswa as $s) {
            $emails[] = $s->email;
            $notifikasi[] = [
                'nama' => $request->nama_materi,
                'siswa_id' => $s->id,
                'key' => 'materi',
                'kode' => $validateMateri['kode'],
            ];
        }

        if ($email_settings && $email_settings->notif_materi == '1') {
            MailHelper::send($emails, 'Materi Baru: ' . $request->nama_materi, 'Materi baru telah diposting oleh ' . session()->get('nama_guru'));
        }

        $uploaded = $request->file('file_materi');
        if ($uploaded) {
            $files = [];
            foreach ((is_array($uploaded) ? $uploaded : [$uploaded]) as $file) {
                $files[] = [
                    'kode' => $validateMateri['kode'],
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            if (!empty($files)) FileModel::insert($files);
        }

        Materi::create($validateMateri);
        if (!empty($notifikasi)) Notifikasi::insert($notifikasi);

        return redirect('/guru/materi')->with('pesan', swal_msg('Success!', 'materi sudah di posting!', 'success'));
    }

    public function show(Materi $materi)
    {
        return view('guru.materi.show', [
            'title' => 'Lihat Materi',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-media_object.css" rel="stylesheet" type="text/css" />
            ',
            'menu' => ['menu' => 'materi', 'expanded' => 'materi'],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'materi' => $materi,
            'files' => FileModel::where('kode', $materi->kode)->get(),
        ]);
    }

    public function edit(Materi $materi)
    {
        return view('guru.materi.edit', [
            'title' => 'Edit Materi',
            'plugin' => '
                <link href="' . url('/assets/cbt') . '/assets/css/components/custom-list-group.css" rel="stylesheet" type="text/css" />
                <link href="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url('/assets/cbt') . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => ['menu' => 'materi', 'expanded' => 'materi'],
            'guru' => Guru::firstWhere('id', $materi->guru_id),
            'materi' => $materi,
            'files' => FileModel::where('kode', $materi->kode)->get(),
            'guru_kelas' => Gurukelas::where('guru_id', $materi->guru_id)->get(),
            'guru_mapel' => Gurumapel::where('guru_id', $materi->guru_id)->get(),
        ]);
    }

    public function update(Request $request, Materi $materi)
    {
        $validateMateri = $request->validate([
            'nama_materi' => 'required',
            'teks' => 'required',
        ]);
        $validateMateri['kelas_id'] = $request->kelas;
        $validateMateri['mapel_id'] = $request->mapel;

        $uploaded = $request->file('file_materi');
        if ($uploaded) {
            $files = [];
            foreach ((is_array($uploaded) ? $uploaded : [$uploaded]) as $file) {
                $files[] = [
                    'kode' => $materi->kode,
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            if (!empty($files)) FileModel::insert($files);
        }

        Materi::where('id', $materi->id)->update($validateMateri);
        return redirect('/guru/materi')->with('pesan', swal_msg('Success!', 'materi sudah di update!', 'success'));
    }

    public function destroy(Materi $materi)
    {
        foreach (FileModel::where('kode', $materi->kode)->get() as $file) {
            delete_public_file('assets/files/' . $file->nama);
        }
        FileModel::where('kode', $materi->kode)->delete();
        Notifikasi::where('kode', $materi->kode)->delete();
        Userchat::where('key', $materi->kode)->delete();
        Materi::destroy($materi->id);

        return redirect('/guru/materi')->with('pesan', swal_msg('Success!', 'materi di hapus!', 'success'));
    }
}
