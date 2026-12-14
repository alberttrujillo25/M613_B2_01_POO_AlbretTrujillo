<?php

namespace App\Models;

use DateTime;

class Prestec{
    private DateTime $dataPrestec;

    private ?DateTime $dataRetorn= null;

    public function __construct(private Material $material, private Usuari $usuari, private int $diesLimitPrestec= 14, ?DateTime $dataPrestec= null){
        $this->dataPrestec= $dataPrestec ?? new DateTime();
    }

    //registrar la devolució del material.
    public function retornar(): void{
        $this->dataRetorn= new DateTime();
    }

    //comprovar si el préstec continua actiu.
    public function estaActiu(): bool{
        return $this->dataRetorn===null;
    }

    //calcular els dies de retard.
    public function calcularDiesRetard(): int{
        $dataLimit= clone $this->dataPrestec;

        $dataLimit->modify("+{$this->diesLimitPrestec} days");

        $dataFinal= $this->dataRetorn ?? new DateTime();

        if ($dataFinal<=$dataLimit){
            return 0;
        }

        return (int) $dataLimit->diff($dataFinal)->days;
    }

    //calcular la multa.
    public function calcularMulta(): float{
        return $this->material->calcularMulta($this->calcularDiesRetard());
    }

    //comprovar si el préstec està vençut.
    public function estaVencut(): bool{
        $dataLimit= clone $this->dataPrestec;

        $dataLimit->modify("+{$this->diesLimitPrestec} days");

        return $this->estaActiu() && new DateTime() > $dataLimit;
    }

    //obtenir els dies pendents.
    public function getDiesPendents(): int{
        $dataLimit= clone $this->dataPrestec;

        $dataLimit->modify("+{$this->diesLimitPrestec} days");

        $diferencia= (new DateTime())->diff($dataLimit);

        $dies= (int) $diferencia->days;

        return $diferencia->invert===1 ? -$dies : $dies;
    }

    //getters.
    public function getMaterial(): Material{
        return $this->material;
    }

    public function getUsuari(): Usuari{
        return $this->usuari;
    }

    public function getDataPrestec(): DateTime{
        return $this->dataPrestec;
    }

    public function getDataRetorn(): ?DateTime{
        return $this->dataRetorn;
    }

    public function getDiesLimitPrestec(): int{
        return $this->diesLimitPrestec;
    }
}
