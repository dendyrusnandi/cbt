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
        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->waktuujian as $s): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
            <?php if ($s->selesai == null): ?>
                <tr>
                    <td><?= e($loop->iteration) ?></td>
                    <td><?= e($s->siswa->nama_siswa) ?></td>
                    <td colspan="4">Belum Mengerjakan Ujian</td>
                </tr>
            <?php else: ?>
                <?php
                    $total_soal_pg = $ujian->detailujian->count();
                    $salah = 0;
                    $benar = 0;
                    $tidakDijawab = 0;
                    foreach ($s->pgsiswa as $jawaban) {
                        if ($jawaban->kode == $ujian->kode) {
                            if($jawaban->detailujian->tipe_soal == 13){
                                $bobot = $jawaban->detailujian->bobot;
                                $total_soal_pg += $bobot - 1; 
                                $cekDijawab = strlen((string)($jawaban->jawaban ?? '')) / 2;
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
                ?>
                <tr>
                    <td><?= e($loop->iteration) ?></td>
                    <td><?= e($s->siswa->nama_siswa) ?></td>
                    <td><?= e($benar) ?></td>
                    <td><?= e($salah) ?></td>
                    <td><?= e($tidakDijawab) ?></td>
                    <td>
                        <?php
                            $nilai = ($benar / $total_soal_pg) * 100;
                        ?>
                        <?= e(round($nilai)) ?>
                    </td>
                </tr> 
            <?php endif; ?>
        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
    </tbody>
</table>
