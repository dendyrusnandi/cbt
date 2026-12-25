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
                    $salah = 0;
                    $benar = 0;
                    $tidakDijawab = 0;
                ?>
                <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($s->pgsiswa as $jawaban): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                    <?php if ($jawaban->kode == $ujian->kode): ?>
                        <?php if ($jawaban->benar == '0'): ?>
                            <?php $salah++ ?>
                        <?php endif; ?>
                        <?php if ($jawaban->benar == '1'): ?>
                            <?php $benar++ ?>
                        <?php endif; ?>
                        <?php if ($jawaban->benar === null): ?>
                            <?php $tidakDijawab++ ?>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                <tr>
                    <td><?= e($loop->iteration) ?></td>
                    <td><?= e($s->siswa->nama_siswa) ?></td>
                    <td><?= e($benar) ?></td>
                    <td><?= e($salah) ?></td>
                    <td><?= e($tidakDijawab) ?></td>
                    <td>
                        <?php
                            $nilai = ($benar / $ujian->detailujian->count()) * 100;
                        ?>
                        <?= e(round($nilai)) ?>
                    </td>
                </tr> 
            <?php endif; ?>
        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
    </tbody>
</table>
