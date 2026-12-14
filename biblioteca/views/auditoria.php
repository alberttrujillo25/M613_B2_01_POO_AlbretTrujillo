
<?php
require __DIR__ . '/nav.php';

$materials = array_merge(
    $biblioteca->llistarDisponibles(),
    $biblioteca->llistarPrestats()
);
?>

<h1>Historial d'auditoria</h1>

<table class="table">
    <thead>
        <tr>
            <th>Material</th>
            <th>Data</th>
            <th>Acció</th>
            <th>Detalls</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $hiHaAccions = false;

        foreach ($materials as $material):
            $historial = $material->obtenirHistorial();

            foreach ($historial as $accio):
                $hiHaAccions = true;
        ?>

            <tr>
                <td>
                    <?= htmlspecialchars($material->getTitol()) ?>
                </td>

                <td>
                    <?= htmlspecialchars($accio['data']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($accio['accio']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($accio['detalls']) ?>
                </td>
            </tr>

        <?php
            endforeach;
        endforeach;
        ?>

        <?php if (!$hiHaAccions): ?>
            <tr>
                <td colspan="4">
                    Encara no hi ha accions registrades.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
