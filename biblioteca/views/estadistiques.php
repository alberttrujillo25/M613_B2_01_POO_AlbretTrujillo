
<?php
require __DIR__ . '/nav.php';

// Obtenim les dades
$disponibles = $biblioteca->llistarDisponibles();
$prestats = $biblioteca->llistarPrestats();
$usuaris = $biblioteca->llistarUsuaris();
$prestecs = $biblioteca->llistarPrestecsActius();
$reserves = $biblioteca->llistarReserves();

// Calculem estadístiques
$totalMaterials = count($disponibles) + count($prestats);
$totalUsuaris = count($usuaris);
$totalPrestecs = count($prestecs);
$totalReserves = count($reserves);

$prestecsVençuts = 0;

foreach ($prestecs as $prestec) {
    if ($prestec->estaVencut()) {
        $prestecsVençuts++;
    }
}
?>

<h1>Estadístiques de la biblioteca</h1>

<div class="stats-grid">

    <div class="stat-card">
        <h3>Total materials</h3>
        <span class="number"><?= $totalMaterials ?></span>
    </div>

    <div class="stat-card">
        <h3>Materials disponibles</h3>
        <span class="number"><?= count($disponibles) ?></span>
    </div>

    <div class="stat-card">
        <h3>Materials prestats</h3>
        <span class="number"><?= count($prestats) ?></span>
    </div>

    <div class="stat-card">
        <h3>Usuaris registrats</h3>
        <span class="number"><?= $totalUsuaris ?></span>
    </div>

    <div class="stat-card">
        <h3>Préstecs actius</h3>
        <span class="number"><?= $totalPrestecs ?></span>
    </div>

    <div class="stat-card">
        <h3>Préstecs vençuts</h3>
        <span class="number"><?= $prestecsVençuts ?></span>
    </div>

    <div class="stat-card">
        <h3>Reserves actives</h3>
        <span class="number"><?= $totalReserves ?></span>
    </div>

</div>

<h2>Materials per tipus</h2>

<table class="table">
    <thead>
        <tr>
            <th>Tipus</th>
            <th>Quantitat</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Llibres</td>
            <td><?= count($biblioteca->llistarPerTipus('Llibre')) ?></td>
        </tr>

        <tr>
            <td>Revistes</td>
            <td><?= count($biblioteca->llistarPerTipus('Revista')) ?></td>
        </tr>

        <tr>
            <td>DVDs</td>
            <td><?= count($biblioteca->llistarPerTipus('DVD')) ?></td>
        </tr>
    </tbody>
</table>
