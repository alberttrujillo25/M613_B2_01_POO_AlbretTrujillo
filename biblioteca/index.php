<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Data\DataGenerator;
use App\Exceptions\MaterialNoDisponibleException;
use Exception;

//iniciem la sessió
session_start();

//reiniciem les dades si s'ha sol·licitat.
if(isset($_GET['page']) && $_GET['page'] === 'reset'){
    session_unset();
    session_destroy();

    header('Location: index.php');
    exit;
}

//creem la biblioteca si encara no existeix.
if (!isset($_SESSION['biblioteca'])) {
    $_SESSION['biblioteca'] = DataGenerator::crear();
}

//recuperem la biblioteca de la sessió.
$biblioteca= $_SESSION['biblioteca'];

//obtenim la pàgina sol·licitada.
$page= $_GET['page'] ?? 'inici';

//evitem que page sigui un valor que no sigui text.
if(!is_string($page)){
    $page= '404';
}

try{
    //seleccionem la vista corresponent.
    $vista= match ($page) {
        'inici'=> 'views/inici.php',

        //materials.
        'materials'=> 'views/materials.php',
        'material'=> 'views/material.php',

        //usuaris.
        'usuaris'=> 'views/usuaris.php',
        'usuari'=> 'views/usuari.php',

        //préstecs.
        'prestec'=> 'views/prestec.php',
        'retorn'=> 'views/retorn.php',
        'prestecs'=> 'views/prestecs.php',

        //reserves.
        'reserva'=> 'views/reserva.php',
        'reserves'=> 'views/reserves.php',

        //estadístiques i auditoria.
        'estadistiques'=> 'views/estadistiques.php',
        'auditoria'=> 'views/auditoria.php',

        //demostracions tècniques.
        'demo_magic'=> 'views/demo_magic.php',
        'demo_serialization'=> 'views/demo_serialization.php',
        'demo_exceptions'=> 'views/demo_exceptions.php',
        'demo_autoload'=> 'views/demo_autoload.php',

        //pàgina no trobada.
        default=> 'views/404.php'
    };

    require __DIR__ . '/' . $vista;

}catch (MaterialNoDisponibleException $e){
    //utilitzem el __toString() personalitzat-
    $error= (string) $e;
    require __DIR__ . '/views/error.php';

}catch (Exception $e){
    //mostrem el missatge de l'excepció.
    $error= $e->getMessage();
    require __DIR__ . '/views/error.php';
}