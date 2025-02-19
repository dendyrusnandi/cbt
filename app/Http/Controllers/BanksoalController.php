<?php

namespace App\Http\Controllers;

use App\Models\BanksoalModel;
use App\Models\DetailbankpgModel;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BankpgImport;
use App\Imports\BankpgMultipleChoiceImport;
use App\Imports\BankBenarSalahImport;
use App\Models\DetailbankessayModel;
use App\Imports\BankCampuranImport;
use App\Imports\BankessayImport;

class BanksoalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('guru.bank-soal.index', [
            'title' => 'Data Bank Soal',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt-malela") . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt-malela") . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url("/assets/cbt-malela") . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => BanksoalModel::where('guru_id', session()->get('id'))->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('guru.bank-soal.create', [
            'title' => 'Tambah Bank Soal Pilihan Ganda',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id'))
        ]);
    }
    public function bank_soal_essay()
    {
        return view('guru.bank-soal.create-essay', [
            'title' => 'Tambah Bank Soal Subjektif',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id'))
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $kode = Str::random(30);

        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $kode,
                'soal' => $soal,
                'pg_1' => 'A. ' . $request->pg_1[$index],
                'pg_2' => 'B. ' . $request->pg_2[$index],
                'pg_3' => 'C. ' . $request->pg_3[$index],
                'pg_4' => 'D. ' . $request->pg_4[$index],
                'pg_5' => 'E. ' . $request->pg_5[$index],
                'jawaban' => $request->jawaban[$index]
            ]);

            $index++;
        }

        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 0,
            'total_soal' => $index
        ];

        BanksoalModel::create($bank_soal);
        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }
    public function bank_pg_excel(Request $request) {
        $kode = Str::random(30);
        $detail_bank_soal = Excel::toArray(new BankpgImport($kode), $request->excel);
        
        if (count($detail_bank_soal) < 0) {
            return redirect('/guru/bank_soal/create')->with('pesan', "
                <script>
                    swal({
                        title: 'Info!',
                        text: 'tidak ada data di dalam file yang di upload',
                        type: 'info',
                        padding: '2em'
                    })
                </script>
            ");
        }
        
        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 0,
            'total_soal' => count($detail_bank_soal[0])
        ];

        BanksoalModel::create($bank_soal);
        Excel::import(new BankpgImport($kode), $request->excel);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }
    public function bank_soal_essay_(Request $request)
    {
        $kode = Str::random(30);

        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $kode,
                'soal' => $soal
            ]);

            $index++;
        }

        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 1,
            'total_soal' => $index
        ];

        BanksoalModel::create($bank_soal);
        DetailbankessayModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BanksoalModel  $banksoalModel
     * @return \Illuminate\Http\Response
     */
    public function show(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.show', [
            'title' => 'Detail Bank Soal Pilihan Ganda',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }
    public function show_essay(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankessayModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.show-essay', [
            'title' => 'Detail Bank Soal Subjektif',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BanksoalModel  $banksoalModel
     * @return \Illuminate\Http\Response
     */
    public function edit(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.edit', [
            'title' => 'Edit Bank Soal Pilihan Ganda',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }
    public function edit_essay(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankessayModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.edit-essay', [
            'title' => 'Edit Bank Soal Subjektif',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BanksoalModel  $banksoalModel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BanksoalModel $bank_soal)
    {
        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $bank_soal->kode,
                'soal' => $soal,
                'pg_1' => 'A. ' . $request->pg_1[$index],
                'pg_2' => 'B. ' . $request->pg_2[$index],
                'pg_3' => 'C. ' . $request->pg_3[$index],
                'pg_4' => 'D. ' . $request->pg_4[$index],
                'pg_5' => 'E. ' . $request->pg_5[$index],
                'jawaban' => $request->jawaban[$index]
            ]);

            $index++;
        }

        $data_bank_soal = [
            'nama' => $request->nama,
            'total_soal' => $index
        ];

        DetailbankpgModel::where('kode', $bank_soal->kode)
                        ->delete();

        BanksoalModel::where('kode', $bank_soal->kode)
                    ->update($data_bank_soal);

        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di edit!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }
    public function update_essay(Request $request, BanksoalModel $bank_soal)
    {
        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $bank_soal->kode,
                'soal' => $soal,
            ]);

            $index++;
        }

        $data_bank_soal = [
            'nama' => $request->nama,
            'total_soal' => $index
        ];

        DetailbankessayModel::where('kode', $bank_soal->kode)
                        ->delete();

        BanksoalModel::where('kode', $bank_soal->kode)
                    ->update($data_bank_soal);

        DetailbankessayModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di edit!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BanksoalModel  $banksoalModel
     * @return \Illuminate\Http\Response
     */
    public function destroy(BanksoalModel $bank_soal)
    {
        if (in_array($bank_soal->jenis, [0, 11, 12, 13, 14])) {
            DetailbankpgModel::where('kode', $bank_soal->kode)
                ->delete();
            BanksoalModel::destroy($bank_soal->id);
        }
        if ($bank_soal->jenis == 1) {
            DetailbankessayModel::where('kode', $bank_soal->kode)
                ->delete();
            BanksoalModel::destroy($bank_soal->id);
        }
                        
        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di hapus!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }


    // pg_multiple_choice
    // ---------------------------------------------------------------------------------------------------------------------------------------------------------
    public function bank_soal_pg_multiple_choice()
    {
        return view('guru.bank-soal.create_pg_multiple_choice', [
            'title' => 'Tambah Bank Soal Pilihan Ganda Multiple Choice',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id'))
        ]);
    }

    public function bank_soal_pg_multiple_choice_(Request $request)
    {
        $kode = Str::random(30);

        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $kode,
                'soal' => $soal,
                'pg_1' => 'A. ' . $request->pg_1[$index],
                'pg_2' => 'B. ' . $request->pg_2[$index],
                'pg_3' => 'C. ' . $request->pg_3[$index],
                'pg_4' => 'D. ' . $request->pg_4[$index],
                'pg_5' => 'E. ' . $request->pg_5[$index],
                'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', $request->jawaban[$index]))
            ]);

            $index++;
        }

        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 11,
            'total_soal' => $index
        ];

        BanksoalModel::create($bank_soal);
        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function show_pg_multiple_choice(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.show_pg_multiple_choice', [
            'title' => 'Detail Bank Soal Pilihan Ganda Multiple Choice',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    public function bank_pg_multiple_choice_excel(Request $request) {
        $kode = Str::random(30);
        $detail_bank_soal = Excel::toArray(new BankpgMultipleChoiceImport($kode), $request->excel);
        
        if (count($detail_bank_soal) < 0) {
            return redirect('/guru/bank_soal/create')->with('pesan', "
                <script>
                    swal({
                        title: 'Info!',
                        text: 'tidak ada data di dalam file yang di upload',
                        type: 'info',
                        padding: '2em'
                    })
                </script>
            ");
        }
        
        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 11,
            'total_soal' => count($detail_bank_soal[0])
        ];

        BanksoalModel::create($bank_soal);
        Excel::import(new BankpgMultipleChoiceImport($kode), $request->excel);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function edit_pg_multiple_choice(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.edit_pg_multiple_choice', [
            'title' => 'Edit Bank Soal Pilihan Ganda Multiple Choice',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    public function update_pg_multiple_choice(Request $request, BanksoalModel $bank_soal)
    {
        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $bank_soal->kode,
                'soal' => $soal,
                'pg_1' => 'A. ' . $request->pg_1[$index],
                'pg_2' => 'B. ' . $request->pg_2[$index],
                'pg_3' => 'C. ' . $request->pg_3[$index],
                'pg_4' => 'D. ' . $request->pg_4[$index],
                'pg_5' => 'E. ' . $request->pg_5[$index],
                'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', $request->jawaban[$index]))
            ]);

            $index++;
        }

        $data_bank_soal = [
            'nama' => $request->nama,
            'total_soal' => $index
        ];

        DetailbankpgModel::where('kode', $bank_soal->kode)
                        ->delete();

        BanksoalModel::where('kode', $bank_soal->kode)
                    ->update($data_bank_soal);

        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di edit!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }



    // benar_salah
    // ---------------------------------------------------------------------------------------------------------------------------------------------------------
    public function bank_soal_benar_salah()
    {
        return view('guru.bank-soal.create_benar_salah', [
            'title' => 'Tambah Bank Soal Benar Salah',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id'))
        ]);
    }

    public function bank_soal_benar_salah_(Request $request)
    {
        $kode = Str::random(30);

        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $kode,
                'soal' => $soal,
                'pg_1' => 'B. Benar',
                'pg_2' => 'S. Salah',
                'pg_3' => '',
                'pg_4' => '',
                'pg_5' => '',
                'jawaban' => strtoupper(preg_replace('/[^B-BS-Sb-bs-s]/', '', $request->jawaban[$index]))
            ]);

            $index++;
        }

        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 12,
            'total_soal' => $index
        ];

        BanksoalModel::create($bank_soal);
        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function show_benar_salah(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.show_benar_salah', [
            'title' => 'Detail Bank Soal Benar Salah',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    public function bank_benar_salah_excel(Request $request) {
        $kode = Str::random(30);
        $detail_bank_soal = Excel::toArray(new BankBenarSalahImport($kode), $request->excel);
        
        if (count($detail_bank_soal) < 0) {
            return redirect('/guru/bank_soal/create')->with('pesan', "
                <script>
                    swal({
                        title: 'Info!',
                        text: 'tidak ada data di dalam file yang di upload',
                        type: 'info',
                        padding: '2em'
                    })
                </script>
            ");
        }
        
        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 12,
            'total_soal' => count($detail_bank_soal[0])
        ];

        BanksoalModel::create($bank_soal);
        Excel::import(new BankBenarSalahImport($kode), $request->excel);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function edit_benar_salah(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.edit_benar_salah', [
            'title' => 'Edit Bank Soal Benar Salah',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    public function update_benar_salah(Request $request, BanksoalModel $bank_soal)
    {
        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $bank_soal->kode,
                'soal' => $soal,
                'pg_1' => 'B. Benar',
                'pg_2' => 'S. Salah',
                'pg_3' => '',
                'pg_4' => '',
                'pg_5' => '',
                'jawaban' => strtoupper(preg_replace('/[^B-BS-Sb-bs-s]/', '', $request->jawaban[$index]))
            ]);

            $index++;
        }

        $data_bank_soal = [
            'nama' => $request->nama,
            'total_soal' => $index
        ];

        DetailbankpgModel::where('kode', $bank_soal->kode)
                        ->delete();

        BanksoalModel::where('kode', $bank_soal->kode)
                    ->update($data_bank_soal);

        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di edit!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }



    // mencocokan_pernyataan
    // ---------------------------------------------------------------------------------------------------------------------------------------------------------
    public function bank_soal_mencocokan_pernyataan()
    {
        return view('guru.bank-soal.create_mencocokan_pernyataan', [
            'title' => 'Tambah Bank Soal Mencocokan Pernyataan',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id'))
        ]);
    }

    public function bank_soal_mencocokan_pernyataan_(Request $request)
    {
        $kode = Str::random(30);

        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->pg_1;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $kode,
                'soal' => "Cocokanlah pernyataan di bawah ini:",
                'pg_1' => 'A. ' . $request->pg_1[$index] . '' . 'A. ' . $request->pg_1_answer[$index],
                'pg_2' => 'B. ' . $request->pg_2[$index] . '' . 'B. ' . $request->pg_2_answer[$index],
                'pg_3' => 'C. ' . $request->pg_3[$index] . '' . 'C. ' . $request->pg_3_answer[$index],
                'pg_4' => 'D. ' . $request->pg_4[$index] . '' . 'D. ' . $request->pg_4_answer[$index],
                'pg_5' => 'E. ' . $request->pg_5[$index] . '' . 'E. ' . $request->pg_5_answer[$index],
                'jawaban' => ''
            ]);

            $index++;
        }

        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 13,
            'total_soal' => $index
        ];

        BanksoalModel::create($bank_soal);
        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function show_mencocokan_pernyataan(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.show_mencocokan_pernyataan', [
            'title' => 'Detail Bank Soal Mencocokan Pernyataan',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    public function edit_mencocokan_pernyataan(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.edit_mencocokan_pernyataan', [
            'title' => 'Edit Bank Soal Mencocokan Pernyataan',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    public function update_mencocokan_pernyataan(Request $request, BanksoalModel $bank_soal)
    {
        $detail_bank_soal = [];
        $index = 0;
        $nama_soal =  $request->pg_1;
        foreach ($nama_soal as $soal) {
            array_push($detail_bank_soal, [
                'kode' => $bank_soal->kode,
                'soal' => "Cocokanlah pernyataan di bawah ini:",
                'pg_1' => 'A. ' . $request->pg_1[$index] . '' . 'A. ' . $request->pg_1_answer[$index],
                'pg_2' => 'B. ' . $request->pg_2[$index] . '' . 'B. ' . $request->pg_2_answer[$index],
                'pg_3' => 'C. ' . $request->pg_3[$index] . '' . 'C. ' . $request->pg_3_answer[$index],
                'pg_4' => 'D. ' . $request->pg_4[$index] . '' . 'D. ' . $request->pg_4_answer[$index],
                'pg_5' => 'E. ' . $request->pg_5[$index] . '' . 'E. ' . $request->pg_5_answer[$index],
                'jawaban' => ''
            ]);

            $index++;
        }

        $data_bank_soal = [
            'nama' => $request->nama,
            'total_soal' => $index
        ];

        DetailbankpgModel::where('kode', $bank_soal->kode)
                        ->delete();

        BanksoalModel::where('kode', $bank_soal->kode)
                    ->update($data_bank_soal);

        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di edit!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }


    // campuran
    // ---------------------------------------------------------------------------------------------------------------------------------------------------------
    public function bank_soal_campuran()
    {
        return view('guru.bank-soal.create_campuran', [
            'title' => 'Tambah Bank Soal Objektif',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id'))
        ]);
    }

    public function bank_soal_campuran_(Request $request)
    {
        $kode = Str::random(30);

        $detail_bank_soal = [];
        $index = 0;
        $index_13 = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            if($request->tipe_soal[$index] == '1') {
                array_push($detail_bank_soal, [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => $request->tipe_soal[$index],
                    'pg_1' => 'A. ' . $request->pg_1[$index],
                    'pg_2' => 'B. ' . $request->pg_2[$index],
                    'pg_3' => 'C. ' . $request->pg_3[$index],
                    'pg_4' => 'D. ' . $request->pg_4[$index],
                    'pg_5' => 'E. ' . $request->pg_5[$index],
                    'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', $request->jawaban[$index])),
                    'bobot' => null,
                ]);                
            } else if($request->tipe_soal[$index] == '11') {
                array_push($detail_bank_soal, [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => $request->tipe_soal[$index],
                    'pg_1' => 'A. ' . $request->pg_1[$index],
                    'pg_2' => 'B. ' . $request->pg_2[$index],
                    'pg_3' => 'C. ' . $request->pg_3[$index],
                    'pg_4' => 'D. ' . $request->pg_4[$index],
                    'pg_5' => 'E. ' . $request->pg_5[$index],
                    'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', $request->jawaban[$index])),
                    'bobot' => null,
                ]);
            } else if($request->tipe_soal[$index] == '12') {
                array_push($detail_bank_soal, [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => $request->tipe_soal[$index],
                    'pg_1' => 'B. Benar',
                    'pg_2' => 'S. Salah',
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => strtoupper(preg_replace('/[^B-BS-Sb-bs-s]/', '', $request->jawaban[$index])),
                    'bobot' => null,
                ]);
            } else if($request->tipe_soal[$index] == '13') {
                $el = $request->no_soal_13[$index_13];
                $pernyataan = "";
                $pengecoh = "";
                $abcd = range('A', 'Z');
                $bobot = 0;
                foreach ($request->{'pg_1_' . $el} as $key => $value) {
                    $bobot++;
                    $pernyataan .= $abcd[$key] . ". " . $value . "" . $abcd[$key] . ". " . $request->{"pg_1_".$el."_answer"}[$key] . "\n";
                }

                $pengecoh = explode("\n", trim($request->{'pg_1_'.$el.'_pengecoh'}));
                $pengecoh = array_map(function($value, $index) {
                    $value = trim($value);
                    return $index < 10 && !empty($value) ? $index . '. ' . $value : null;
                }, $pengecoh, array_keys($pengecoh));
                $pengecoh = array_filter($pengecoh);
                $pengecoh = implode("\n", $pengecoh);

                array_push($detail_bank_soal, [
                    'kode' => $kode,
                    'soal' => $soal,
                    'tipe_soal' => $request->tipe_soal[$index],
                    'pg_1' => $pernyataan,
                    'pg_2' => $pengecoh,
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => '',
                    'bobot' => $bobot,
                ]);
                $index_13++;
            }

            $index++;
        }

        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->nama,
            'jenis' => 14,
            'total_soal' => $index
        ];

        BanksoalModel::create($bank_soal);
        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function show_campuran(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.show_campuran', [
            'title' => 'Detail Bank Soal Objektif',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    public function bank_campuran_excel(Request $request) {
        $kode = Str::random(30);
        $detail_bank_soal = Excel::toArray(new BankCampuranImport($kode), $request->excel);
        
        if (count($detail_bank_soal) < 0) {
            return redirect('/guru/bank_soal/bank_soal_campuran')->with('pesan', "
                <script>
                    swal({
                        title: 'Info!',
                        text: 'tidak ada data di dalam file yang di upload',
                        type: 'info',
                        padding: '2em'
                    })
                </script>
            ");
        }
        
        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 14,
            'total_soal' => count($detail_bank_soal[0])
        ];

        BanksoalModel::create($bank_soal);
        Excel::import(new BankCampuranImport($kode), $request->excel);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function edit_campuran(BanksoalModel $bank_soal)
    {
        $detail_bank_soal = DetailbankpgModel::where('kode', $bank_soal->kode)->get();
        return view('guru.bank-soal.edit_campuran', [
            'title' => 'Edit Bank Soal Objektif',
            'plugin' => '
                <link href="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets/cbt-malela") . '/plugins/file-upload/file-upload-with-preview.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
            ',
            'menu' => [
                'menu' => 'bank_soal',
                'expanded' => 'bank_soal'
            ],
            'guru' => Guru::firstWhere('id', session()->get('id')),
            'bank_soal' => $bank_soal,
            'detail_bank_soal' => $detail_bank_soal
        ]);
    }

    public function update_campuran(Request $request, BanksoalModel $bank_soal)
    {
        $detail_bank_soal = [];
        $index = 0;
        $index_13 = 0;
        $nama_soal =  $request->soal;
        foreach ($nama_soal as $soal) {
            if($request->tipe_soal[$index] == '1') {
                array_push($detail_bank_soal, [
                    'kode' => $bank_soal->kode,
                    'soal' => $soal,
                    'tipe_soal' => $request->tipe_soal[$index],
                    'pg_1' => 'A. ' . $request->pg_1[$index],
                    'pg_2' => 'B. ' . $request->pg_2[$index],
                    'pg_3' => 'C. ' . $request->pg_3[$index],
                    'pg_4' => 'D. ' . $request->pg_4[$index],
                    'pg_5' => 'E. ' . $request->pg_5[$index],
                    'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', $request->jawaban[$index])),
                    'bobot' => null,
                ]);                
            } else if($request->tipe_soal[$index] == '11') {
                array_push($detail_bank_soal, [
                    'kode' => $bank_soal->kode,
                    'soal' => $soal,
                    'tipe_soal' => $request->tipe_soal[$index],
                    'pg_1' => 'A. ' . $request->pg_1[$index],
                    'pg_2' => 'B. ' . $request->pg_2[$index],
                    'pg_3' => 'C. ' . $request->pg_3[$index],
                    'pg_4' => 'D. ' . $request->pg_4[$index],
                    'pg_5' => 'E. ' . $request->pg_5[$index],
                    'jawaban' => strtoupper(preg_replace('/[^A-Ea-e]/', '', $request->jawaban[$index])),
                    'bobot' => null,
                ]);
            } else if($request->tipe_soal[$index] == '12') {
                array_push($detail_bank_soal, [
                    'kode' => $bank_soal->kode,
                    'soal' => $soal,
                    'tipe_soal' => $request->tipe_soal[$index],
                    'pg_1' => 'B. Benar',
                    'pg_2' => 'S. Salah',
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => strtoupper(preg_replace('/[^B-BS-Sb-bs-s]/', '', $request->jawaban[$index])),
                    'bobot' => null,
                ]);
            } else if($request->tipe_soal[$index] == '13') {
                $el = $request->no_soal_13[$index_13];
                $pernyataan = "";
                $pengecoh = "";
                $abcd = range('A', 'Z');
                $bobot = 0;
                foreach ($request->{'pg_1_' . $el} as $key => $value) {
                    $bobot++;
                    $pernyataan .= $abcd[$key] . ". " . $value . "" . $abcd[$key] . ". " . $request->{"pg_1_".$el."_answer"}[$key] . "\n";
                }

                $pengecoh = explode("\n", trim($request->{'pg_1_'.$el.'_pengecoh'}));
                $pengecoh = array_map(function($value, $index) {
                    $value = trim($value);
                    return $index < 10 && !empty($value) ? $index . '. ' . $value : null;
                }, $pengecoh, array_keys($pengecoh));
                $pengecoh = array_filter($pengecoh);
                $pengecoh = implode("\n", $pengecoh);

                array_push($detail_bank_soal, [
                    'kode' => $bank_soal->kode,
                    'soal' => $soal,
                    'tipe_soal' => $request->tipe_soal[$index],
                    'pg_1' => $pernyataan,
                    'pg_2' => $pengecoh,
                    'pg_3' => '',
                    'pg_4' => '',
                    'pg_5' => '',
                    'jawaban' => '',
                    'bobot' => $bobot,
                ]);
                $index_13++;
            }

            $index++;
        }

        $data_bank_soal = [
            'nama' => $request->nama,
            'total_soal' => $index
        ];

        DetailbankpgModel::where('kode', $bank_soal->kode)
                        ->delete();

        BanksoalModel::where('kode', $bank_soal->kode)
                    ->update($data_bank_soal);

        DetailbankpgModel::insert($detail_bank_soal);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di edit!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }



    public function bank_essay_excel(Request $request) {
        $kode = Str::random(30);
        $detail_bank_soal = Excel::toArray(new BankessayImport($kode), $request->excel);
        
        if (count($detail_bank_soal) < 0) {
            return redirect('/guru/bank_soal/bank_soal_essay')->with('pesan', "
                <script>
                    swal({
                        title: 'Info!',
                        text: 'tidak ada data di dalam file yang di upload',
                        type: 'info',
                        padding: '2em'
                    })
                </script>
            ");
        }

        
        $bank_soal = [
            'kode' => $kode,
            'guru_id' => session()->get('id'),
            'nama' => $request->e_nama,
            'jenis' => 1,
            'total_soal' => count($detail_bank_soal[0])
        ];

        BanksoalModel::create($bank_soal);
        Excel::import(new BankessayImport($kode), $request->excel);

        return redirect('/guru/bank_soal')->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'Bank Soal di simpan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }
}
