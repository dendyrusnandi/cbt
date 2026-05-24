<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\BanksoalModel;
use App\Models\DetailbankpgModel;
use App\Models\DetailbankessayModel;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use App\Models\Ujian;
use App\Models\DetailUjian;
use App\Models\DetailEssay;
use App\Models\WaktuUjian;
use App\Models\PgSiswa;
use App\Models\EssaySiswa;
use App\Mail\NotifUjian;
use App\Models\EmailSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BankpgImport;
use App\Imports\BankessayImport;
use App\Imports\BankCampuranImport;
use App\Imports\CampuranImport;
use App\Imports\EssayImport;
use App\Exports\PgExport;
use App\Exports\EssayExport;
use App\Exports\CampuranExport;

class AdminBanksoalController extends Controller
{
    private function adminData()
    {
        return Admin::firstWhere('id', session()->get('id'));
    }

    private function menuData($sub = '')
    {
        return [
            'menu'     => 'bank_soal',
            'expanded' => 'bank_soal',
            'collapse' => '',
            'sub'      => $sub,
        ];
    }

    // =========================================================
    // BANK SOAL
    // =========================================================

    public function index()
    {
        return view('admin.bank-soal.index', [
            'title'     => 'Semua Bank Soal',
            'plugin'    => '
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.js"></script>
            ',
            'menu'      => $this->menuData(),
            'admin'     => $this->adminData(),
            'bank_soal' => BanksoalModel::with('guru')->get(),
        ]);
    }

    public function show(BanksoalModel $bank_soal)
    {
        $detail = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('admin.bank-soal.show', [
            'title'           => 'Detail Bank Soal',
            'plugin'          => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
            ',
            'menu'            => $this->menuData(),
            'admin'           => $this->adminData(),
            'bank_soal'       => $bank_soal,
            'detail_bank_soal' => $detail,
        ]);
    }

    public function show_essay(BanksoalModel $bank_soal)
    {
        $detail = DetailbankessayModel::where('kode', $bank_soal->kode)->get();
        return view('admin.bank-soal.show-essay', [
            'title'           => 'Detail Bank Soal Essay',
            'plugin'          => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
            ',
            'menu'            => $this->menuData(),
            'admin'           => $this->adminData(),
            'bank_soal'       => $bank_soal,
            'detail_bank_soal' => $detail,
        ]);
    }

    public function create()
    {
        return view('admin.bank-soal.create', [
            'title'  => 'Tambah Bank Soal Objektif',
            'plugin' => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu'   => $this->menuData(),
            'admin'  => $this->adminData(),
            'guru'   => Guru::all(),
        ]);
    }

    public function create_essay()
    {
        return view('admin.bank-soal.create-essay', [
            'title'  => 'Tambah Bank Soal Essay',
            'plugin' => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu'   => $this->menuData(),
            'admin'  => $this->adminData(),
            'guru'   => Guru::all(),
        ]);
    }

    public function store(Request $request)
    {
        $kode = Str::random(30);
        $detail = [];
        $index  = 0;

        foreach ($request->soal as $soal) {
            array_push($detail, [
                'kode'    => $kode,
                'soal'    => $soal,
                'pg_1'    => 'A. ' . $request->pg_1[$index],
                'pg_2'    => 'B. ' . $request->pg_2[$index],
                'pg_3'    => 'C. ' . $request->pg_3[$index],
                'pg_4'    => 'D. ' . $request->pg_4[$index],
                'pg_5'    => 'E. ' . $request->pg_5[$index],
                'jawaban' => $request->jawaban[$index],
            ]);
            $index++;
        }

        BanksoalModel::create([
            'kode'       => $kode,
            'guru_id'    => $request->guru_id,
            'nama'       => $request->nama,
            'jenis'      => 0,
            'total_soal' => $index,
        ]);
        DetailbankpgModel::insert($detail);

        return redirect('/admin/bank_soal')->with('pesan', "<script>swal({title:'Berhasil!',text:'Bank Soal disimpan!',type:'success',padding:'2em'})</script>");
    }

    public function store_essay(Request $request)
    {
        $kode = Str::random(30);
        $detail = [];
        $index  = 0;

        foreach ($request->soal as $soal) {
            array_push($detail, [
                'kode'          => $kode,
                'soal'          => $soal,
                'kunci_jawaban' => $request->kunci_jawaban[$index] ?? null,
                'bobot'         => $request->bobot[$index] ?? 10,
            ]);
            $index++;
        }

        BanksoalModel::create([
            'kode'       => $kode,
            'guru_id'    => $request->guru_id,
            'nama'       => $request->nama,
            'jenis'      => 1,
            'total_soal' => $index,
        ]);
        DetailbankessayModel::insert($detail);

        return redirect('/admin/bank_soal')->with('pesan', "<script>swal({title:'Berhasil!',text:'Bank Soal disimpan!',type:'success',padding:'2em'})</script>");
    }

    public function edit(BanksoalModel $bank_soal)
    {
        $detail = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('admin.bank-soal.edit', [
            'title'            => 'Edit Bank Soal',
            'plugin'           => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu'             => $this->menuData(),
            'admin'            => $this->adminData(),
            'bank_soal'        => $bank_soal,
            'detail_bank_soal' => $detail,
        ]);
    }

    public function edit_essay(BanksoalModel $bank_soal)
    {
        $detail = DetailbankessayModel::where('kode', $bank_soal->kode)->get();
        return view('admin.bank-soal.edit-essay', [
            'title'            => 'Edit Bank Soal Essay',
            'plugin'           => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu'             => $this->menuData(),
            'admin'            => $this->adminData(),
            'bank_soal'        => $bank_soal,
            'detail_bank_soal' => $detail,
        ]);
    }

    public function update(Request $request, BanksoalModel $bank_soal)
    {
        $detail = [];
        $index  = 0;

        foreach ($request->soal as $soal) {
            array_push($detail, [
                'kode'    => $bank_soal->kode,
                'soal'    => $soal,
                'pg_1'    => 'A. ' . $request->pg_1[$index],
                'pg_2'    => 'B. ' . $request->pg_2[$index],
                'pg_3'    => 'C. ' . $request->pg_3[$index],
                'pg_4'    => 'D. ' . $request->pg_4[$index],
                'pg_5'    => 'E. ' . $request->pg_5[$index],
                'jawaban' => $request->jawaban[$index],
            ]);
            $index++;
        }

        DetailbankpgModel::where('kode', $bank_soal->kode)->delete();
        BanksoalModel::where('kode', $bank_soal->kode)->update(['nama' => $request->nama, 'total_soal' => $index]);
        DetailbankpgModel::insert($detail);

        return redirect('/admin/bank_soal')->with('pesan', "<script>swal({title:'Berhasil!',text:'Bank Soal diupdate!',type:'success',padding:'2em'})</script>");
    }

    public function update_essay(Request $request, BanksoalModel $bank_soal)
    {
        $detail = [];
        $index  = 0;

        foreach ($request->soal as $soal) {
            array_push($detail, [
                'kode'          => $bank_soal->kode,
                'soal'          => $soal,
                'kunci_jawaban' => $request->kunci_jawaban[$index] ?? null,
                'bobot'         => $request->bobot[$index] ?? 10,
            ]);
            $index++;
        }

        DetailbankessayModel::where('kode', $bank_soal->kode)->delete();
        BanksoalModel::where('kode', $bank_soal->kode)->update(['nama' => $request->nama, 'total_soal' => $index]);
        DetailbankessayModel::insert($detail);

        return redirect('/admin/bank_soal')->with('pesan', "<script>swal({title:'Berhasil!',text:'Bank Soal diupdate!',type:'success',padding:'2em'})</script>");
    }

    public function destroy(BanksoalModel $bank_soal)
    {
        if ($bank_soal->jenis == 1) {
            DetailbankessayModel::where('kode', $bank_soal->kode)->delete();
        } else {
            DetailbankpgModel::where('kode', $bank_soal->kode)->delete();
        }
        BanksoalModel::destroy($bank_soal->id);

        return redirect('/admin/bank_soal')->with('pesan', "<script>swal({title:'Berhasil!',text:'Bank Soal dihapus!',type:'success',padding:'2em'})</script>");
    }

    // =========================================================
    // UJIAN CREATE (Admin bisa pilih semua guru/kelas/mapel)
    // =========================================================

    public function create_ujian()
    {
        return view('admin.ujian.create', [
            'title'  => 'Buat Ujian Objektif',
            'plugin' => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.js"></script>
            ',
            'menu'       => ['menu' => 'ujian', 'expanded' => 'ujian', 'collapse' => '', 'sub' => ''],
            'admin'      => $this->adminData(),
            'guru'       => Guru::all(),
            'kelas'      => Kelas::all(),
            'mapel'      => Mapel::all(),
            'bank_soal'  => BanksoalModel::whereIn('jenis', [0, 11, 12, 13, 14])->get(),
        ]);
    }

    public function store_ujian(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/admin/ujian/create')->with('pesan', "<script>swal({title:'Error!',text:'Belum ada siswa di kelas tersebut!',type:'error',padding:'2em'})</script>")->withInput();
        }

        $kode = Str::random(30);
        $detail = [];
        $index  = 0;

        foreach ($request->soal as $soal) {
            array_push($detail, [
                'kode'    => $kode,
                'soal'    => $soal,
                'pg_1'    => 'A. ' . $request->pg_1[$index],
                'pg_2'    => 'B. ' . $request->pg_2[$index],
                'pg_3'    => 'C. ' . $request->pg_3[$index],
                'pg_4'    => 'D. ' . $request->pg_4[$index],
                'pg_5'    => 'E. ' . $request->pg_5[$index],
                'jawaban' => $request->jawaban[$index],
            ]);
            $index++;
        }

        $waktu_ujian = [];
        foreach ($siswa as $s) {
            $waktu_ujian[] = ['kode' => $kode, 'siswa_id' => $s->id];
        }

        Ujian::insert([
            'kode'     => $kode,
            'nama'     => $request->nama,
            'jenis'    => 0,
            'guru_id'  => $request->guru_id,
            'kelas_id' => $request->kelas,
            'mapel_id' => $request->mapel,
            'jam'      => $request->jam,
            'menit'    => $request->menit,
            'acak'     => $request->acak,
        ]);
        DetailUjian::insert($detail);
        WaktuUjian::insert($waktu_ujian);

        return redirect('/admin/ujian')->with('pesan', "<script>swal({title:'Berhasil!',text:'Ujian berhasil dibuat!',type:'success',padding:'2em'})</script>");
    }

    public function create_ujian_essay()
    {
        return view('admin.ujian.create-essay', [
            'title'  => 'Buat Ujian Essay',
            'plugin' => '
                <link href="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.js"></script>
            ',
            'menu'      => ['menu' => 'ujian', 'expanded' => 'ujian', 'collapse' => '', 'sub' => ''],
            'admin'     => $this->adminData(),
            'guru'      => Guru::all(),
            'kelas'     => Kelas::all(),
            'mapel'     => Mapel::all(),
            'bank_soal' => BanksoalModel::where('jenis', 1)->get(),
        ]);
    }

    public function store_ujian_essay(Request $request)
    {
        $siswa = Siswa::where('kelas_id', $request->kelas)->get();
        if ($siswa->count() == 0) {
            return redirect('/admin/ujian/create_essay')->with('pesan', "<script>swal({title:'Error!',text:'Belum ada siswa di kelas tersebut!',type:'error',padding:'2em'})</script>")->withInput();
        }

        $kode = Str::random(30);
        $detail = [];

        foreach ($request->soal as $index => $soal) {
            $detail[] = [
                'kode'          => $kode,
                'soal'          => $soal,
                'kunci_jawaban' => $request->kunci_jawaban[$index] ?? null,
                'bobot'         => $request->bobot[$index] ?? 10,
            ];
        }

        $waktu_ujian = [];
        foreach ($siswa as $s) {
            $waktu_ujian[] = ['kode' => $kode, 'siswa_id' => $s->id];
        }

        Ujian::insert([
            'kode'     => $kode,
            'nama'     => $request->nama,
            'jenis'    => 1,
            'guru_id'  => $request->guru_id,
            'kelas_id' => $request->kelas,
            'mapel_id' => $request->mapel,
            'jam'      => $request->jam,
            'menit'    => $request->menit,
        ]);
        DetailEssay::insert($detail);
        WaktuUjian::insert($waktu_ujian);

        return redirect('/admin/ujian')->with('pesan', "<script>swal({title:'Berhasil!',text:'Ujian essay berhasil dibuat!',type:'success',padding:'2em'})</script>");
    }
}
