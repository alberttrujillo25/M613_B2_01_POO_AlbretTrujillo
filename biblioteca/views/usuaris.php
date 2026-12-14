
<?php
require __DIR__ . '/nav.php';

$usuaris = $biblioteca->llistarUsuaris();
?>

<h1>Llistat d'usuaris</h1>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Préstecs actius</th>
            <th>Accions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($usuaris as $usuari): ?>
            <tr>
                <td><?= $usuari->getId() ?></td>
                <td><?= htmlspecialchars($usuari->getNom()) ?></td>
                <td><?= htmlspecialchars($usuari->email) ?></td>
                <td><?= $usuari->getNumeroMaterialsPrestats() ?></td>
                <td>
                    <a href="index.php?page=usuari&id=<?= $usuari->getId() ?>">
                        Veure perfil
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
