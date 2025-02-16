<table>
    <thead>
        <tr>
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
                <tr>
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
                <tr>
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
