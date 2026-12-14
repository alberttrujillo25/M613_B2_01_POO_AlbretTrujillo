
<?php
require __DIR__ . '/nav.php';

$prestecs = $biblioteca->llistarPrestecsActius();
?>

<h1>Préstecs actius</h1>

<table class="table">
    <thead>
        <tr>
            <th>Material</th>
            <th>Usuari</th>
            <th>Data préstec</th>
            <th>Dies pendents</th>
            <th>Estat</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($prestecs as $prestec): ?>
            <?php
                $vençut = $prestec->estaVencut();
                $dies = $prestec->getDiesPendents();
            ?>

            <tr>
                <td>
                    <?= htmlspecialchars($prestec->getMaterial()->getTitol()) ?>
                </td>

                <td>
                    <?= htmlspecialchars($prestec->getUsuari()->getNom()) ?>
                </td>

                <td>
                    <?= $prestec->getDataPrestec()->format('d/m/Y') ?>
                </td>

                <td>
                    <?= $dies ?>
                </td>

                <td>
                    <?php if ($vençut): ?>
                        <strong style="color: red;">Vençut</strong>
                    <?php else: ?>
                        <span style="color: green;">Actiu</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
