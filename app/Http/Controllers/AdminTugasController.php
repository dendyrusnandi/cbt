<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Tugas;
use App\Models\TugasSiswa;
use App\Models\FileModel;
use App\Models\Userchat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminTugasController extends Controller
{
    private function adminData()
    {
        return Admin::firstWhere('id', session()->get('id'));
    }

    private function menuData()
    {
        return ['menu' => 'tugas', 'expanded' => 'tugas', 'collapse' => '', 'sub' => ''];
    }

    public function index()
    {
        return view('admin.tugas.index', [
            'title'  => 'Semua Tugas',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.js"></script>
            ',
            'menu'   => $this->menuData(),
            'admin'  => $this->adminData(),
            'tugas'  => Tugas::with('guru')->get(),
        ]);
    }

    public function show(Tugas $tuga)
    {
        $tugas_siswa = TugasSiswa::where('kode', $tuga->kode)->get();
        return view('admin.tugas.show', [
            'title'       => 'Lihat Tugas',
            'plugin'      => '',
            'menu'        => $this->menuData(),
            'admin'       => $this->adminData(),
            'tugas'       => $tuga,
            'tugas_siswa' => $tugas_siswa,
            'files'       => FileModel::where('kode', $tuga->kode)->get(),
        ]);
    }

    public function create()
    {
        return view('admin.tugas.create', [
            'title'  => 'Tambah Tugas',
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
        $request->validate(['nama_tugas' => 'required', 'teks' => 'required']);

        $kode = Str::random(20);
        $data = [
            'kode'      => $kode,
            'nama_tugas' => $request->nama_tugas,
            'teks'      => $request->teks,
            'guru_id'   => $request->guru_id,
            'kelas_id'  => $request->kelas,
            'mapel_id'  => $request->mapel,
            'due_date'  => $request->tgl . ' ' . $request->jam_due,
        ];

        if ($request->file('file_tugas')) {
            $files = [];
            foreach ($request->file('file_tugas') as $file) {
                $files[] = [
                    'kode' => $kode,
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            FileModel::insert($files);
        }

        Tugas::create($data);

        return redirect('/admin/tugas')->with('pesan', "<script>swal({title:'Berhasil!',text:'Tugas berhasil ditambahkan!',type:'success',padding:'2em'})</script>");
    }

    public function edit(Tugas $tuga)
    {
        return view('admin.tugas.edit', [
            'title'  => 'Edit Tugas',
            'plugin' => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu'   => $this->menuData(),
            'admin'  => $this->adminData(),
            'tugas'  => $tuga,
            'files'  => FileModel::where('kode', $tuga->kode)->get(),
            'guru'   => Guru::all(),
            'kelas'  => Kelas::all(),
            'mapel'  => Mapel::all(),
        ]);
    }

    public function update(Request $request, Tugas $tuga)
    {
        $request->validate(['nama_tugas' => 'required', 'teks' => 'required']);

        $data = [
            'nama_tugas' => $request->nama_tugas,
            'teks'       => $request->teks,
            'kelas_id'   => $request->kelas,
            'mapel_id'   => $request->mapel,
            'due_date'   => $request->tgl . ' ' . $request->jam_due,
        ];

        if ($request->file('file_tugas')) {
            $files = [];
            foreach ($request->file('file_tugas') as $file) {
                $files[] = [
                    'kode' => $tuga->kode,
                    'nama' => Str::replace('assets/files/', '', $file->store('assets/files')),
                ];
            }
            FileModel::insert($files);
        }

        Tugas::where('id', $tuga->id)->update($data);

        return redirect('/admin/tugas')->with('pesan', "<script>swal({title:'Berhasil!',text:'Tugas berhasil diupdate!',type:'success',padding:'2em'})</script>");
    }

    public function destroy(Tugas $tuga)
    {
        $files = FileModel::where('kode', $tuga->kode)->get();
        foreach ($files as $file) {
            Storage::delete('assets/files/' . $file->nama);
        }
        FileModel::where('kode', $tuga->kode)->delete();
        TugasSiswa::where('kode', $tuga->kode)->delete();
        Userchat::where('key', $tuga->kode)->delete();
        Tugas::destroy($tuga->id);

        return redirect('/admin/tugas')->with('pesan', "<script>swal({title:'Berhasil!',text:'Tugas dihapus!',type:'success',padding:'2em'})</script>");
    }
}
