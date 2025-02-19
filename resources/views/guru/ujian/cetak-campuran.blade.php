<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nilai Ujian</title>
    <link href="{{ url('/assets/cbt-malela') }}/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <h2 class="text-center">NILAI UJIAN</h2>
    <hr>
    <table cellpadding="3">
        <tr>
            <td>Ujian</td>
            <td> : {{ $ujian->nama }} | {{ ($ujian->jenis == 14) ? 'Soal Objektif' : 'Soal Subjektif' }}</td>
        </tr>
        <tr>
            <td>Mapel</td>
            <td> : {{ $ujian->mapel->nama_mapel }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td> : {{ $ujian->kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td>Total Soal</td>
            <td> : {{ $ujian->detailujian->count() }} soal</td>
        </tr>
    </table>
    <table class="table table-bordered text-nowrap mt-3">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Benar</th>
                <th>Salah</th>
                <th>Tidak Dijawab</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ujian->waktuujian as $s)
                @if ($s->selesai == null)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->siswa->nama_siswa }}</td>
                        <td colspan="4">Belum Mengerjakan Ujian</td>
                    </tr>
                @else
                    @php
                        $total_soal_pg = $ujian->detailujian->count();
                        $salah = 0;
                        $benar = 0;
                        $tidakDijawab = 0;
                        foreach ($s->pgsiswa as $jawaban) {
                            if ($jawaban->kode == $ujian->kode) {
                                if($jawaban->detailujian->tipe_soal == 13){
                                    $bobot = $jawaban->detailujian->bobot;
                                    $total_soal_pg += $bobot - 1; 
                                    $cekDijawab = strlen($jawaban->jawaban) / 2;
                                    $benar += $jawaban->benar;
                                    $tidakDijawab +=  $bobot - $cekDijawab;
                                    $salah += $cekDijawab - $jawaban->benar;
                                } else {
                                    if ($jawaban->benar == '0') {
                                        $salah++;
                                    } elseif ($jawaban->benar == '1') {
                                        $benar++;
                                    } elseif ($jawaban->benar === null) {
                                        $tidakDijawab++;
                                    }
                                }
                            }
                        }
                    @endphp
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->siswa->nama_siswa }}</td>
                        <td>{{ $benar }}</td>
                        <td>{{ $salah }}</td>
                        <td>{{ $tidakDijawab }}</td>
                        <td>
                            @php
                                $nilai = ($benar / $total_soal_pg) * 100;
                            @endphp
                            {{ round($nilai) }}
                        </td>
                    </tr> 
                @endif
            @endforeach
        </tbody>
    </table>
    <script>
        window.print();
    </script>
</body>
</html>