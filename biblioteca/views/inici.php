<?php
require __DIR__ . '/nav.php';

//obtenim les dades de la biblioteca.
$totalDisponibles= count($biblioteca->llistarDisponibles());
$totalPrestats= count($biblioteca->llistarPrestats());
$totalMaterials= $totalDisponibles + $totalPrestats;

$totalUsuaris= count($biblioteca->llistarUsuaris());
$totalPrestecs= count($biblioteca->llistarPrestecsActius());
$totalReserves= count($biblioteca->llistarReserves());
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Inici</title>
</head>
<body>

    <h1><?= htmlspecialchars($biblioteca->getNom()) ?></h1>
    <h2>Panell de control</h2>

    <div class="stats-grid">

        <div class="stat-card">
            <h3>Total materials</h3>
            <span class="number"><?= $totalMaterials ?></span>
        </div>

        <div class="stat-card">
            <h3>Materials disponibles</h3>
            <span class="number"><?= $totalDisponibles ?></span>
        </div>

        <div class="stat-card">
            <h3>Materials prestats</h3>
            <span class="number"><?= $totalPrestats ?></span>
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
            <h3>Reserves actives</h3>
            <span class="number"><?= $totalReserves ?></span>
        </div>

    </div>

    <p>
        <a href="index.php?page=reset">
            Reiniciar les dades
        </a>
    </p>

</body>
</html>