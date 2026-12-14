<?php

require __DIR__ . '/nav.php';

echo '<h1>Llistat de materials</h1>';

$materials = $biblioteca->llistarDisponibles();
$prestats = $biblioteca->llistarPrestats();

$materials = array_merge($materials, $prestats);

?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Títol</th>
            <th>Autor</th>
            <th>Tipus</th>
            <th>Estat</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($materials as $material): ?>
            <tr>
                <td><?= $material->getId() ?></td>
                <td><?= htmlspecialchars($material->getTitol()) ?></td>
                <td><?= htmlspecialchars($material->getAutor()) ?></td>
                <td><?= htmlspecialchars($material->getTipus()) ?></td>
                <td>
                    <?= $material->isDisponible() ? 'Disponible' : 'Prestat' ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>