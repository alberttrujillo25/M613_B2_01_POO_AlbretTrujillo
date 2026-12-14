<?php

namespace App\Models;

use App\Interfaces\Reservable;
use InvalidArgumentException;
use App\Traits\GestioReserves;

class DVD extends Material implements Reservable{
    use GestioReserves;
    
    private int $duracio;

    public function __construct(int $id, string $titol, string $autor, int $anyPublicacio, int $duracio){
        parent::__construct($id, $titol, $autor, $anyPublicacio);

        $this->setDuracio($duracio);
    }

    public function calcularMulta(int $diesRetard): float{
        return max(0, $diesRetard) * 1.00; //evita numeros negatius.
    }

    public function getTipus(): string{
        return 'DVD';
    }

    public function getDuracio(): int{
        return $this->duracio;
    }

    public function setDuracio(int $minuts): void{
        if($minuts<=0){
            throw new InvalidArgumentException(
                'La duració ha de ser superior a zero.'
            );
        }

        $this->duracio= $minuts;
    }

    public function getDuracioFormatada(): string{
        $hores= intdiv($this->duracio, 60); //duració hores.
        $minuts= $this->duracio % 60; //duració minuts.

        return sprintf('%dh %02dmin', $hores, $minuts);
    }
}
