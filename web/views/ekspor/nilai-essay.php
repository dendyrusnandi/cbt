<table>
        <thead>
            <tr class="text-center">
                <th>Nama Siswa</th>
                <th>Soal Dijawab</th>
                <th>Tidak dijawab</th>
                <th>Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($ujian->waktuujian as $s): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                <?php if ($s->selesai == null): ?>
                    <tr class="text-center">
                        <td><?= e($s->siswa->nama_siswa) ?></td>
                        <td colspan="3">Belum Mengerjakan Ujian</td>
                    </tr>
                <?php else: ?>
                    <tr class="text-center">
                        <?php
                            $soalDijawab = 0;
                            $tidakDijawab = 0;
                        ?>
                        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($s->essaysiswa as $soal): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                            <?php if ($soal->kode == $ujian->kode): ?>
                                <?php if ($soal->jawaban === null): ?>
                                    <?php $tidakDijawab++ ?>
                                <?php endif; ?>
                                <?php if ($soal->jawaban !== null): ?>
                                    <?php $soalDijawab++ ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                        <td><?= e($s->siswa->nama_siswa) ?></td>
                        <td><?= e($soalDijawab) ?></td>
                        <td><?= e($tidakDijawab) ?></td>
                        <td><?= e($s->essaysiswa->sum('nilai')) ?></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
        </tbody>
    </table>