<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Materi;
use App\Models\FileModel;
use App\Models\Notifikasi;
use App\Models\Userchat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminMateriController extends Controller
{
    private function adminData()
    {
        return Admin::firstWhere('id', session()->get('id'));
    }

    private function menuData()
    {
        return ['menu' => 'materi', 'expanded' => 'materi', 'collapse' => '', 'sub' => ''];
    }

    public function index()
    {
        return view('admin.materi.index', [
            'title'  => 'Semua Materi',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.js"></script>
            ',
            'menu'   => $this->menuData(),
            'admin'  => $this->adminData(),
            'materi' => Materi::with('guru')->get(),
        ]);
    }

    public function show(Materi $materi)
    {
        return view('admin.materi.show', [
            'title'  => 'Lihat Materi',
            'plugin' => '',
            'menu'   => $this->menuData(),
            'admin'  => $this->adminData(),
            'materi' => $materi,
            'files'  => FileModel::where('kode', $materi->kode)->get(),
        ]);
    }

    public function create()
    {
        return view('admin.materi.create', [
            'title'  => 'Tambah Materi',
            'plugin' => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu'   => $this->menuData(),
            'admin'  => $this->adminData(),
            'guru'   => Guru::all(),
            'kelas'  => Kelas::all(),
            'mapel'  => Mapel::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['nama_materi' => 'required', 'teks' => 'required']);

        $kode = Str::random(20);
        $data = [
            'kode'       => $kode,
            'nama_materi' => $request->nama_materi,
            'teks'       => $request->teks,
            'guru_id'    => $request->guru_id,
            'kelas_id'   => $request->kelas,
            'mapel_id'   => $request->mapel,
        ];

        if ($request->file('file_materi')) {
            $files = [];
            foreach ($request->file('file_materi') as $file) {
                $files[] = [
                    'kode' => $kode,
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            FileModel::insert($files);
        }

        Materi::create($data);

        return redirect('/admin/materi')->with('pesan', "<script>swal({title:'Berhasil!',text:'Materi berhasil ditambahkan!',type:'success',padding:'2em'})</script>");
    }

    public function edit(Materi $materi)
    {
        return view('admin.materi.edit', [
            'title'  => 'Edit Materi',
            'plugin' => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu'   => $this->menuData(),
            'admin'  => $this->adminData(),
            'materi' => $materi,
            'files'  => FileModel::where('kode', $materi->kode)->get(),
            'guru'   => Guru::all(),
            'kelas'  => Kelas::all(),
            'mapel'  => Mapel::all(),
        ]);
    }

    public function update(Request $request, Materi $materi)
    {
        $request->validate(['nama_materi' => 'required', 'teks' => 'required']);

        $data = [
            'nama_materi' => $request->nama_materi,
            'teks'        => $request->teks,
            'kelas_id'    => $request->kelas,
            'mapel_id'    => $request->mapel,
        ];

        if ($request->file('file_materi')) {
            $files = [];
            foreach ($request->file('file_materi') as $file) {
                $files[] = [
                    'kode' => $materi->kode,
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            FileModel::insert($files);
        }

        Materi::where('id', $materi->id)->update($data);

        return redirect('/admin/materi')->with('pesan', "<script>swal({title:'Berhasil!',text:'Materi berhasil diupdate!',type:'success',padding:'2em'})</script>");
    }

    public function destroy(Materi $materi)
    {
        $files = FileModel::where('kode', $materi->kode)->get();
        foreach ($files as $file) {
            Storage::delete('assets/files/' . $file->nama);
        }
        FileModel::where('kode', $materi->kode)->delete();
        Notifikasi::where('kode', $materi->kode)->delete();
        Userchat::where('key', $materi->kode)->delete();
        Materi::destroy($materi->id);

        return redirect('/admin/materi')->with('pesan', "<script>swal({title:'Berhasil!',text:'Materi dihapus!',type:'success',padding:'2em'})</script>");
    }
}
