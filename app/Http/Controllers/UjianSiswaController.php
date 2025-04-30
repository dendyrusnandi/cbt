<?php

namespace App\Http\Controllers;

use App\Models\DetailEssay;
use App\Models\DetailUjian;
use App\Models\EssaySiswa;
use App\Models\Notifikasi;
use App\Models\PgSiswa;
use App\Models\Siswa;
use App\Models\TugasSiswa;
use App\Models\Ujian;
use App\Models\WaktuUjian;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class UjianSiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function hasOngoingUjian($siswaId)
    {
        return DB::table('waktu_ujian')
            ->where('siswa_id', $siswaId)
            ->whereNotNull('waktu_berakhir')
            ->whereNull('selesai')
            ->exists();
    }



    public function index()
    {
        
        
        $notif_tugas = TugasSiswa::where('siswa_id', session()->get('id'))
            ->where('date_send', null)
            ->get();
        $notif_ujian = WaktuUjian::where('siswa_id', session()->get('id'))
            ->where('selesai', null)
            ->get();
        $ujian = WaktuUjian::where('siswa_id', session()->get('id'))
            ->orderBy('id', 'desc')
            ->get();


        return view('siswa.ujian.index', [
            'title' => 'Data Ujian',
            'plugin' => '
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.css">
                <link rel="stylesheet" type="text/css" href="' . url("/assets/cbt") . '/plugins/table/datatable/dt-global_style.css">
                <script src="' . url("/assets/cbt") . '/plugins/table/datatable/datatables.js"></script>
                <script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'hide_materi' => $this->hasOngoingUjian(session()->get('id')),
            ],
            'siswa' => Siswa::firstWhere('id', session()->get('id')),
            'notif_tugas' => $notif_tugas,
            'notif_materi' => Notifikasi::where('siswa_id', session()->get('id'))->get(),
            'notif_ujian' => $notif_ujian,
            'ujian' => $ujian
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian/' . $request->kode)->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'ujian sudah dikerjakan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }
    public function store_essay(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_essay/' . $request->kode)->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'ujian sudah dikerjakan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Ujian  $ujian
     * @return \Illuminate\Http\Response
     */
    public function show(Ujian $ujian)
    {
        $notif_tugas = TugasSiswa::where('siswa_id', session()->get('id'))
            ->where('date_send', null)
            ->get();
        $notif_ujian = WaktuUjian::where('siswa_id', session()->get('id'))
            ->where('selesai', null)
            ->get();

        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();
        if ($pg_siswa->count() == 0) {
            $data_pg_siswa = [];
            foreach ($ujian->detailujian as $soal) {
                array_push($data_pg_siswa, [
                    'detail_ujian_id' => $soal->id,
                    'kode' => $soal->kode,
                    'siswa_id' => session()->get('id')
                ]);
            }

            if ($ujian->acak == 1) {
                $randomize = collect($data_pg_siswa)->shuffle();
                $soal_pg_siswa = $randomize->toArray();
            } else {
                $soal_pg_siswa = $data_pg_siswa;
            }


            $timestamp = strtotime(date('Y-m-d H:i', time()));
            $waktu_berakhir =  date('Y-m-d H:i', strtotime("+$ujian->jam hour +$ujian->menit minute", $timestamp));

            $data_waktu_ujian = [
                'waktu_berakhir' => $waktu_berakhir
            ];
            WaktuUjian::where('kode', $ujian->kode)
                ->where('siswa_id', session()->get('id'))
                ->update($data_waktu_ujian);

            PgSiswa::insert($soal_pg_siswa);
        }

        $waktu_ujian = WaktuUjian::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->first();
        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();

        return view('siswa.ujian.show', [
            'title' => 'Ujian Pilihan Ganda',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'hide_materi' => $this->hasOngoingUjian(session()->get('id')),
            ],
            'siswa' => Siswa::firstWhere('id', session()->get('id')),
            'notif_tugas' => $notif_tugas,
            'notif_materi' => Notifikasi::where('siswa_id', session()->get('id'))->get(),
            'notif_ujian' => $notif_ujian,
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian
        ]);
    }
    public function essay(Ujian $ujian)
    {
        $notif_tugas = TugasSiswa::where('siswa_id', session()->get('id'))
            ->where('date_send', null)
            ->get();
        $notif_ujian = WaktuUjian::where('siswa_id', session()->get('id'))
            ->where('selesai', null)
            ->get();

        $essay_siswa = EssaySiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();

        if ($essay_siswa->count() == 0) {
            $data_essay_siswa = [];
            foreach ($ujian->detailessay as $soal) {
                array_push($data_essay_siswa, [
                    'detail_ujian_id' => $soal->id,
                    'kode' => $soal->kode,
                    'siswa_id' => session()->get('id')
                ]);
            }

            $timestamp = strtotime(date('Y-m-d H:i', time()));
            $waktu_berakhir =  date('Y-m-d H:i', strtotime("+$ujian->jam hour +$ujian->menit minute", $timestamp));

            $data_waktu_ujian = [
                'waktu_berakhir' => $waktu_berakhir
            ];
            WaktuUjian::where('kode', $ujian->kode)
                ->where('siswa_id', session()->get('id'))
                ->update($data_waktu_ujian);

            EssaySiswa::insert($data_essay_siswa);
        }

        $waktu_ujian = WaktuUjian::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->first();
        $essay_siswa = EssaySiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();

        return view('siswa.ujian.show-essay', [
            'title' => 'Ujian Subjektif',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'hide_materi' => $this->hasOngoingUjian(session()->get('id')),
            ],
            'siswa' => Siswa::firstWhere('id', session()->get('id')),
            'notif_tugas' => $notif_tugas,
            'notif_materi' => Notifikasi::where('siswa_id', session()->get('id'))->get(),
            'notif_ujian' => $notif_ujian,
            'ujian' => $ujian,
            'essay_siswa' => $essay_siswa,
            'waktu_ujian' => $waktu_ujian
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Ujian  $ujian
     * @return \Illuminate\Http\Response
     */
    public function edit(Ujian $ujian)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Ujian  $ujian
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Ujian $ujian)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Ujian  $ujian
     * @return \Illuminate\Http\Response
     */
    public function destroy(Ujian $ujian)
    {
        //
    }

    public function simpan_pg(Request $request)
    {
        $id_detail_ujian = $request->idDetail;
        $id_pg = $request->id_pg;
        $jawaban = $request->jawaban;

        $detail_ujian = DetailUjian::firstWhere('id', $id_detail_ujian);

        if ($jawaban == $detail_ujian->jawaban) {
            $benar = 1;
        } else {
            $benar = 0;
        }

        $data = [
            'jawaban' => $jawaban,
            'benar' => $benar
        ];

        try {
            PgSiswa::where('id', $id_pg)
                ->update($data);
            echo 'jawaban dikirim';
        } catch (\Exception $exeption) {
            echo $exeption->getMessage();
        }
    }
    public function ragu_pg(Request $request)
    {
        PgSiswa::where('id', $request->id_pg)
            ->update(['ragu' => $request->ragu]);
        echo 'checked ragu';
    }
    public function simpan_essay(Request $request)
    {
        $id_detail_ujian = $request->idDetail;
        $id_essay = $request->id_essay;
        $jawaban = $request->jawaban;
        try {
            EssaySiswa::where('id', $id_essay)
                ->update(['jawaban' => $jawaban]);
            echo 'jawaban dikirim';
        } catch (\Exception $exeption) {
            echo $exeption->getMessage();
        }
    }
    public function ragu_essay(Request $request)
    {
        EssaySiswa::where('id', $request->id_essay)
            ->update(['ragu' => $request->ragu]);

        echo 'checked ragu';
    }


    // pg_multiple_choice
    // ---------------------------------------------------------------------------------------------------------------------------------------------------------
    public function pg_multiple_choice(Ujian $ujian)
    {
        $notif_tugas = TugasSiswa::where('siswa_id', session()->get('id'))
            ->where('date_send', null)
            ->get();
        $notif_ujian = WaktuUjian::where('siswa_id', session()->get('id'))
            ->where('selesai', null)
            ->get();

        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();
        if ($pg_siswa->count() == 0) {
            $data_pg_siswa = [];
            foreach ($ujian->detailujian as $soal) {
                array_push($data_pg_siswa, [
                    'detail_ujian_id' => $soal->id,
                    'kode' => $soal->kode,
                    'siswa_id' => session()->get('id')
                ]);
            }

            if ($ujian->acak == 1) {
                $randomize = collect($data_pg_siswa)->shuffle();
                $soal_pg_siswa = $randomize->toArray();
            } else {
                $soal_pg_siswa = $data_pg_siswa;
            }


            $timestamp = strtotime(date('Y-m-d H:i', time()));
            $waktu_berakhir =  date('Y-m-d H:i', strtotime("+$ujian->jam hour +$ujian->menit minute", $timestamp));

            $data_waktu_ujian = [
                'waktu_berakhir' => $waktu_berakhir
            ];
            WaktuUjian::where('kode', $ujian->kode)
                ->where('siswa_id', session()->get('id'))
                ->update($data_waktu_ujian);

            PgSiswa::insert($soal_pg_siswa);
        }

        $waktu_ujian = WaktuUjian::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->first();
        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();

        return view('siswa.ujian.show_pg_multiple_choice', [
            'title' => 'Ujian Pilihan Ganda Multiple Choice',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'hide_materi' => $this->hasOngoingUjian(session()->get('id')),
            ],
            'siswa' => Siswa::firstWhere('id', session()->get('id')),
            'notif_tugas' => $notif_tugas,
            'notif_materi' => Notifikasi::where('siswa_id', session()->get('id'))->get(),
            'notif_ujian' => $notif_ujian,
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian
        ]);
    }

    public function store_pg_multiple_choice(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_pg_multiple_choice/' . $request->kode)->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'ujian sudah dikerjakan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function simpan_pg_multiple_choice(Request $request)
    {
        $id_detail_ujian = $request->idDetail;
        $id_pg = $request->id_pg;
        $jawaban = $request->jawaban;

        $detail_ujian = DetailUjian::firstWhere('id', $id_detail_ujian);

        $detail_ujian_jawaban = str_split($detail_ujian->jawaban);
        $jawaban_siswa = str_split($jawaban);

        sort($detail_ujian_jawaban);
        sort($jawaban_siswa);

        if (implode("", $detail_ujian_jawaban) == implode("", $jawaban_siswa)) {
            $benar = 1;
        } else {    
            $benar = 0;
        }

        $data = [
            'jawaban' => $jawaban,
            'benar' => $benar
        ];

        try {
            PgSiswa::where('id', $id_pg)
                ->update($data);
            if($jawaban == "") echo $id_detail_ujian;
            else echo 'jawaban dikirim';
        } catch (\Exception $exeption) {
            echo $exeption->getMessage();
        }
    }

    public function ragu_pg_multiple_choice(Request $request)
    {
        PgSiswa::where('id', $request->id_pg)
            ->update(['ragu' => $request->ragu]);
        echo 'checked ragu';
    }



    // benar_salah
    // ---------------------------------------------------------------------------------------------------------------------------------------------------------
    public function benar_salah(Ujian $ujian)
    {
        $notif_tugas = TugasSiswa::where('siswa_id', session()->get('id'))
            ->where('date_send', null)
            ->get();
        $notif_ujian = WaktuUjian::where('siswa_id', session()->get('id'))
            ->where('selesai', null)
            ->get();

        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();
        if ($pg_siswa->count() == 0) {
            $data_pg_siswa = [];
            foreach ($ujian->detailujian as $soal) {
                array_push($data_pg_siswa, [
                    'detail_ujian_id' => $soal->id,
                    'kode' => $soal->kode,
                    'siswa_id' => session()->get('id')
                ]);
            }

            if ($ujian->acak == 1) {
                $randomize = collect($data_pg_siswa)->shuffle();
                $soal_pg_siswa = $randomize->toArray();
            } else {
                $soal_pg_siswa = $data_pg_siswa;
            }


            $timestamp = strtotime(date('Y-m-d H:i', time()));
            $waktu_berakhir =  date('Y-m-d H:i', strtotime("+$ujian->jam hour +$ujian->menit minute", $timestamp));

            $data_waktu_ujian = [
                'waktu_berakhir' => $waktu_berakhir
            ];
            WaktuUjian::where('kode', $ujian->kode)
                ->where('siswa_id', session()->get('id'))
                ->update($data_waktu_ujian);

            PgSiswa::insert($soal_pg_siswa);
        }

        $waktu_ujian = WaktuUjian::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->first();
        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();

        return view('siswa.ujian.show_benar_salah', [
            'title' => 'Ujian Benar Salah',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'hide_materi' => $this->hasOngoingUjian(session()->get('id')),
            ],
            'siswa' => Siswa::firstWhere('id', session()->get('id')),
            'notif_tugas' => $notif_tugas,
            'notif_materi' => Notifikasi::where('siswa_id', session()->get('id'))->get(),
            'notif_ujian' => $notif_ujian,
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian
        ]);
    }

    public function store_benar_salah(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_benar_salah/' . $request->kode)->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'ujian sudah dikerjakan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function simpan_benar_salah(Request $request)
    {
        $id_detail_ujian = $request->idDetail;
        $id_pg = $request->id_pg;
        $jawaban = $request->jawaban;

        $detail_ujian = DetailUjian::firstWhere('id', $id_detail_ujian);

        $detail_ujian_jawaban = str_split($detail_ujian->jawaban);
        $jawaban_siswa = str_split($jawaban);

        sort($detail_ujian_jawaban);
        sort($jawaban_siswa);

        if (implode("", $detail_ujian_jawaban) == implode("", $jawaban_siswa)) {
            $benar = 1;
        } else {    
            $benar = 0;
        }

        $data = [
            'jawaban' => $jawaban,
            'benar' => $benar
        ];

        try {
            PgSiswa::where('id', $id_pg)
                ->update($data);
            echo 'jawaban dikirim';
        } catch (\Exception $exeption) {
            echo $exeption->getMessage();
        }
    }

    public function ragu_benar_salah(Request $request)
    {
        PgSiswa::where('id', $request->id_pg)
            ->update(['ragu' => $request->ragu]);
        echo 'checked ragu';
    }



    // mencocokan_pernyataan
    // ---------------------------------------------------------------------------------------------------------------------------------------------------------
    public function mencocokan_pernyataan(Ujian $ujian)
    {
        $notif_tugas = TugasSiswa::where('siswa_id', session()->get('id'))
            ->where('date_send', null)
            ->get();
        $notif_ujian = WaktuUjian::where('siswa_id', session()->get('id'))
            ->where('selesai', null)
            ->get();

        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();
        if ($pg_siswa->count() == 0) {
            $data_pg_siswa = [];
            foreach ($ujian->detailujian as $soal) {
                array_push($data_pg_siswa, [
                    'detail_ujian_id' => $soal->id,
                    'kode' => $soal->kode,
                    'siswa_id' => session()->get('id')
                ]);
            }

            if ($ujian->acak == 1) {
                $randomize = collect($data_pg_siswa)->shuffle();
                $soal_pg_siswa = $randomize->toArray();
            } else {
                $soal_pg_siswa = $data_pg_siswa;
            }


            $timestamp = strtotime(date('Y-m-d H:i', time()));
            $waktu_berakhir =  date('Y-m-d H:i', strtotime("+$ujian->jam hour +$ujian->menit minute", $timestamp));

            $data_waktu_ujian = [
                'waktu_berakhir' => $waktu_berakhir
            ];
            WaktuUjian::where('kode', $ujian->kode)
                ->where('siswa_id', session()->get('id'))
                ->update($data_waktu_ujian);

            PgSiswa::insert($soal_pg_siswa);
        }

        $waktu_ujian = WaktuUjian::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->first();
        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();

        return view('siswa.ujian.show_mencocokan_pernyataan', [
            'title' => 'Ujian Mencocokan Pernyataan',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'hide_materi' => $this->hasOngoingUjian(session()->get('id')),
            ],
            'siswa' => Siswa::firstWhere('id', session()->get('id')),
            'notif_tugas' => $notif_tugas,
            'notif_materi' => Notifikasi::where('siswa_id', session()->get('id'))->get(),
            'notif_ujian' => $notif_ujian,
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian
        ]);
    }

    public function store_mencocokan_pernyataan(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_mencocokan_pernyataan/' . $request->kode)->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'ujian sudah dikerjakan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function simpan_mencocokan_pernyataan(Request $request)
    {
        $id_detail_ujian = $request->idDetail;
        $id_pg = $request->id_pg;
        $jawaban = $request->jawaban;

        $detail_ujian = DetailUjian::firstWhere('id', $id_detail_ujian);

        $detail_ujian_jawaban = str_split($detail_ujian->jawaban);
        // $jawaban_siswa = str_split($jawaban);

        // sort($detail_ujian_jawaban);
        // sort($jawaban_siswa);

        // format jawaban
        $jawaban = substr($jawaban, 0, -1);
        $jawaban_siswa = explode(";", $jawaban);
        $jawaban_final_siswa = "";
        // loop
        $cek_benar = 0;
        for ($i = 0; $i < count($jawaban_siswa); $i++) {
            if(substr($jawaban_siswa[$i], 5,1) == substr($jawaban_siswa[$i], 16,1) && !empty($jawaban_siswa[$i])) {
                $cek_benar++;
            }
            $jawaban_final_siswa .= substr($jawaban_siswa[$i], 5,1) . substr($jawaban_siswa[$i], 16,1);
            
            // echo substr($jawaban_siswa[$i], 5,1) . "="  . substr($jawaban_siswa[$i], 16,1) . "\n";
        }


        // if ($cek_benar >= 5) {
            $benar = $cek_benar;
        // } else {    
            // $benar = 0;
        // }

        $jawaban_final_siswa = !empty($jawaban_final_siswa) ? $jawaban_final_siswa : null;
        $data = [
            'jawaban' => $jawaban_final_siswa,
            'benar' => $benar
        ];

        try {
            PgSiswa::where('id', $id_pg)
                ->update($data);
            echo "jawaban dikirim";
        } catch (\Exception $exeption) {
            echo $exeption->getMessage();
        }
    }

    public function ragu_mencocokan_pernyataan(Request $request)
    {
        PgSiswa::where('id', $request->id_pg)
            ->update(['ragu' => $request->ragu]);
        echo 'checked ragu';
    }

    // campuran
    // ---------------------------------------------------------------------------------------------------------------------------------------------------------
    public function campuran(Ujian $ujian)
    {
        $notif_tugas = TugasSiswa::where('siswa_id', session()->get('id'))
            ->where('date_send', null)
            ->get();
        $notif_ujian = WaktuUjian::where('siswa_id', session()->get('id'))
            ->where('selesai', null)
            ->get();

        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();
        if ($pg_siswa->count() == 0) {
            $data_pg_siswa = [];
            foreach ($ujian->detailujian as $soal) {
                array_push($data_pg_siswa, [
                    'detail_ujian_id' => $soal->id,
                    'kode' => $soal->kode,
                    'siswa_id' => session()->get('id')
                ]);
            }

            if ($ujian->acak == 1) {
                $randomize = collect($data_pg_siswa)->shuffle();
                $soal_pg_siswa = $randomize->toArray();
            } else {
                $soal_pg_siswa = $data_pg_siswa;
            }


            $timestamp = strtotime(date('Y-m-d H:i', time()));
            $waktu_berakhir =  date('Y-m-d H:i', strtotime("+$ujian->jam hour +$ujian->menit minute", $timestamp));

            $data_waktu_ujian = [
                'waktu_berakhir' => $waktu_berakhir
            ];
            WaktuUjian::where('kode', $ujian->kode)
                ->where('siswa_id', session()->get('id'))
                ->update($data_waktu_ujian);

            PgSiswa::insert($soal_pg_siswa);
        }

        $waktu_ujian = WaktuUjian::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->first();
        $pg_siswa = PgSiswa::where('kode', $ujian->kode)
            ->where('siswa_id', session()->get('id'))
            ->get();

        return view('siswa.ujian.show_campuran', [
            'title' => 'Ujian Soal Objektif',
            'plugin' => '
                <link href="' . url("/assets") . '/ew/css/style.css" rel="stylesheet" type="text/css" />
                <script src="' . url("/assets") . '/ew/js/examwizard.js"></script>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
            ',
            'menu' => [
                'menu' => 'ujian',
                'expanded' => 'ujian',
                'hide_materi' => $this->hasOngoingUjian(session()->get('id')),
            ],
            'siswa' => Siswa::firstWhere('id', session()->get('id')),
            'notif_tugas' => $notif_tugas,
            'notif_materi' => Notifikasi::where('siswa_id', session()->get('id'))->get(),
            'notif_ujian' => $notif_ujian,
            'ujian' => $ujian,
            'pg_siswa' => $pg_siswa,
            'waktu_ujian' => $waktu_ujian
        ]);
    }

    public function store_campuran(Request $request)
    {
        WaktuUjian::where('kode', $request->kode)
            ->where('siswa_id', session()->get('id'))
            ->update(['selesai' => 1]);

        return redirect('/siswa/ujian_campuran/' . $request->kode)->with('pesan', "
            <script>
                swal({
                    title: 'Success!',
                    text: 'ujian sudah dikerjakan!',
                    type: 'success',
                    padding: '2em'
                })
            </script>
        ");
    }

    public function simpan_campuran(Request $request)
    {
        $id_detail_ujian = $request->idDetail;
        $id_pg = $request->id_pg;
        $jawaban = $request->jawaban;

        $detail_ujian = DetailUjian::firstWhere('id', $id_detail_ujian);

        $detail_ujian_jawaban = str_split($detail_ujian->jawaban);
        $jawaban_siswa = str_split($jawaban);

        sort($detail_ujian_jawaban);
        sort($jawaban_siswa);

        if (implode("", $detail_ujian_jawaban) == implode("", $jawaban_siswa)) {
            $benar = 1;
        } else {    
            $benar = 0;
        }

        $data = [
            'jawaban' => $jawaban,
            'benar' => $benar
        ];

        try {
            PgSiswa::where('id', $id_pg)
                ->update($data);
            if($jawaban == "") echo $id_detail_ujian;
            else echo 'jawaban dikirim';
        } catch (\Exception $exeption) {
            echo $exeption->getMessage();
        }
    }

}
