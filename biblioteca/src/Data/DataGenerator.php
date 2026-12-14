<?php

namespace App\Data;

use App\Models\Biblioteca;
use App\Models\Llibre;
use App\Models\Revista;
use App\Models\DVD;
use App\Models\Usuari;
use DateTime;

class DataGenerator{
    public static function crear(): Biblioteca{
        $biblioteca= new Biblioteca('Biblioteca Central');

        //1. crear llibres.
        $llibres= [
            new Llibre(1, 'El nom de la rosa', 'Umberto Eco', 1980, 500),
            new Llibre(2, '1984', 'George Orwell', 1949, 328),
            new Llibre(3, 'Don Quijote de la Mancha', 'Miguel de Cervantes', 1605, 863),
            new Llibre(4, 'La plaça del Diamant', 'Mercè Rodoreda', 1962, 256)
        ];

        foreach($llibres as $llibre){
            $biblioteca->afegirMaterial($llibre);
        }

        //2. crear revistes.
        $revistes= [
            new Revista(5, 'National Geographic', 'Diversos autors', 2025, 120),
            new Revista(6, 'Muy Interesante', 'Diversos autors', 2024, 350),
            new Revista(7, 'Cavall Fort', 'Diversos autors', 2025, 1450)
        ];

        foreach($revistes as $revista){
            $biblioteca->afegirMaterial($revista);
        }

        //3. crear DVD.
        $dvds= [
            new DVD(8, 'El rei lleó', 'Roger Allers i Rob Minkoff', 1994, 88),
            new DVD(9, 'Interstellar', 'Christopher Nolan', 2014, 169),
            new DVD(10, 'Titanic', 'James Cameron', 1997, 195)
        ];

        foreach($dvds as $dvd){
            $biblioteca->afegirMaterial($dvd);
        }

        //4. crear usuaris.
        $usuaris= [
            new Usuari(1, 'Anna Puig', 'anna@mail.com'),
            new Usuari(2, 'Joan Garcia', 'joan@mail.com'),
            new Usuari(3, 'Maria Soler', 'maria@mail.com'),
            new Usuari(4, 'Pere Vila', 'pere@mail.com')
        ];

        foreach($usuaris as $usuari){
            $biblioteca->afegirUsuari($usuari);
        }

        //5. crear dos préstecs actius.
        //el primer es va fer fa 20 dies i està vençut.
        $biblioteca->prestarMaterial(
            1,
            1,
            new DateTime('-20 days')
        );

        //el segon s'ha fet avui.
        $biblioteca->prestarMaterial(8, 2);

        //6. crear una reserva.
        $llibreReservat= $biblioteca->cercarPerId(2);

        $llibreReservat->reservar('Maria Soler');

        return $biblioteca;
    }
}
