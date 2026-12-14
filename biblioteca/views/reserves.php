
<?php
require __DIR__ . '/nav.php';

$reserves = $biblioteca->llistarReserves();
?>

<h1>Reserves actives</h1>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Material</th>
            <th>Tipus</th>
            <th>Usuari</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($reserves as $material): ?>
            <tr>
                <td><?= $material->getId() ?></td>

                <td>
                    <?= htmlspecialchars($material->getTitol()) ?>
                </td>

                <td>
                    <?= htmlspecialchars($material->getTipus()) ?>
                </td>

                <td>
                    <?= htmlspecialchars($material->getUsuariReserva()) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
