@extends('template.main')
@section('content')
    @include('template.navbar.guru')

    <!--  BEGIN CONTENT AREA  -->
    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <div class="row layout-top-spacing">
                <div class="col-lg-12 layout-spacing">
                    <div class="widget shadow p-3">
                        <div class="widget-heading">
                            <h6 class="text-center">{{ $ujian->nama }}</h6>
                            Nama Siswa : {{ $siswa->nama_siswa }}
                        </div>
                        <div class="widget-content">
                            <div class="table-responsive mt-2">
                                <table class="table table-bordered text-nowrap">
                                    <thead>
                                        <tr class="text-center">
                                            <th>No Soal</th>
                                            <th>Kunci Jawaban</th>
                                            <th>Jawaban Siswa</th>
                                            <th>Status</th>
                                            <th>Ragu Ragu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($ujian_siswa as $us)
                                            <?php 
                                                $_cekDijawab = strlen($us->jawaban) / 2; 
                                                $_tidakDijawab =  $us->detailujian->bobot - $_cekDijawab;
                                                $_salah = $_cekDijawab - $us->benar;
                                            ?>
                                            <tr class="text-center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <?php
                                                        if($us->detailujian->tipe_soal == 13){
                                                            $pg_1_lines = explode("\n", trim($us->detailujian->pg_1));
                                                            foreach ($pg_1_lines as $line) {
                                                                if(trim($line) == '') continue;
                                                                $parts = explode("", $line);
                                                                $_soal = substr($parts[0], 3);
                                                                $_jawaban= substr($parts[1], 3);
                                                                echo $_soal . " -> ". $_jawaban . "<br>";
                                                            }
                                                        } else {
                                                            echo $us->detailujian->jawaban;
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        if($us->detailujian->tipe_soal == 13){
                                                            $jawaban_siswa = [];
                                                            foreach ($pg_1_lines as $line) {
                                                                if(trim($line) == '') continue;
                                                                $parts = explode("", $line);
                                                                $pg_1_answer[substr($parts[1], 0, 1)] = substr($parts[1], 3);
                                                            }
                                                            $pg_1_answer['0'] = 'TIDAK DIJAWAB';

                                                            $pg_2_lines = explode("\n", trim($us->detailujian->pg_2));
                                                            foreach ($pg_2_lines as $line) {
                                                                if(trim($line) == '') continue;
                                                                $pg_1_answer[substr($line, 0, 1)] = substr($line, 3);
                                                            }

                                                            if(!empty($us->jawaban)){
                                                                $j = 1;
                                                                for ($i = 0; $i < strlen($us->jawaban)-1; $i+=2){
                                                                    $jawaban_siswa[substr($us->jawaban,$i,1)] = substr($us->jawaban,$i+1,1);
                                                                    // echo substr($us->jawaban,$i,1) . ' -> ' . substr($us->jawaban,$i+1,1). "<br>";
                                                                    $j++;
                                                                }
                                                            }

                                                            $pg_1_lines = explode("\n", trim($us->detailujian->pg_1));
                                                            foreach ($pg_1_lines as $line) {
                                                                if(trim($line) == '') continue;
                                                                $parts = explode("", $line);
                                                                $_soal = substr($parts[0], 3);
                                                                $_jawaban= substr($parts[1], 3);
                                                                if(isset($jawaban_siswa[substr($parts[1], 0, 1)])){
                                                                    if(substr($parts[1], 0, 1) == $jawaban_siswa[substr($parts[1], 0, 1)])
                                                                        echo '<span class="">'.$_soal . " -> ". $pg_1_answer[$jawaban_siswa[substr($parts[1], 0, 1)]] . ' (&#10003;)</span><br>';
                                                                    else
                                                                        echo '<span class="text-danger">'.$_soal . " -> ". $pg_1_answer[$jawaban_siswa[substr($parts[1], 0, 1)]] . " (x)</span><br>";
                                                                } else {
                                                                    echo '<span class="text-secondary">'.$_soal . " -> (tidak dijawab)</span><br>";
                                                                }
                                                            }
 
                                                        } else {
                                                            echo (($us->jawaban === null) ? 'TIDAK DIJAWAB' : $us->jawaban );
                                                        }
                                                    ?>
                                                    
                                                </td>
                                                <td>
                                                    @if($us->jawaban === null) TIDAK DIJAWAB &nbsp;@endif
                                                    @if($us->benar >= 1) {{$us->benar}} BENAR &nbsp;@endif
                                                    @if($_salah >= 1) {{$_salah}} SALAH &nbsp;@endif
                                                    @if($_tidakDijawab >= 1) {{$_tidakDijawab}} TIDAK DIJAWAB @endif
                                                </td>
                                                <td>
                                                    {{ ($us->ragu == null) ? 'TIDAK' : 'YA' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ url('/guru/ujian_campuran/' . $ujian->kode) }}" class="btn btn-danger btn-sm"><span data-feather="arrow-left-circle"></span> kembali</a>

        </div>
        @include('template.footer')
    </div>
    <!--  END CONTENT AREA  -->
    {!! session('pesan') !!}
    @include('error.ew-t-p-s')
@endsection
