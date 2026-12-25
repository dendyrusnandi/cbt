<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama guru</th>
            <th>Gender</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($guru as $g): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
            <tr>
                <td><?= e($loop->iteration) ?></td>
                <td><?= e($g->nama_guru) ?></td>
                <td><?= e($g->gender) ?></td>
                <td><?= e($g->email) ?></td>
            </tr>
        <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
    </tbody>
</table>
