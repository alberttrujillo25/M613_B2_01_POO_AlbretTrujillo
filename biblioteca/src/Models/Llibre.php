<?php

namespace App\Models;

use App\Interfaces\Reservable;
use InvalidArgumentException;
use App\Traits\GestioReserves;

class Llibre extends Material implements Reservable{ //hereda de la classe pare i implementa la interficie Reservable.
    use GestioReserves;

    private int $numeroPagines;

    public function __construct(int $id, string $titol, string $autor, int $anyPublicacio, int $numeroPagines){
        parent::__construct($id, $titol, $autor, $anyPublicacio); //inicialitza el constructor pare.

        $this->setNumeroPagines($numeroPagines);
    }

    public function calcularMulta(int $diesRetard): float{
        return max(0, $diesRetard) * 0.50;
    }

    public function getTipus(): string{
        return 'Llibre';
    }

    public function getNumeroPagines(): int{
        return $this->numeroPagines;
    }

    public function setNumeroPagines(int $pagines): void{ //valida numero pagines.
        if($pagines<=0){
            throw new InvalidArgumentException('El nombre de pàgines ha de ser superior a zero.'); //controla l'error amb una excepció.
        }

        $this->numeroPagines = $pagines;
    }
}
