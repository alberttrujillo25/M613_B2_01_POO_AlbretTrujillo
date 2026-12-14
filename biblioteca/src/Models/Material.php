<?php

namespace App\Models;

use App\Traits\Auditoria; //per fer servir els metodes i propietats de Auditoria.

abstract class Material{ //no es poden crear objectes Material directament.
    use Auditoria;

    protected bool $disponible= true; //per classes filles.

    public function __construct(protected int $id, protected string $titol, protected string $autor, protected int $anyPublicacio){

    }

    //mètodes abstractes.
    abstract public function calcularMulta(int $diesRetard): float;

    abstract public function getTipus(): string;

    //prestar un material.
    public function prestar(): bool{
        if(!$this->disponible){
            return false;
        }

        $this->disponible= false;
        $this->registrarAccio('prestat');

        return true;
    }

    //retornar un material.
    public function retornar(): void{
        $this->disponible= true;
        $this->registrarAccio('retornat');
    }

    //convertir el material a text.
    public function __toString(): string{
        $estat= $this->disponible ? 'Disponible' : 'No disponible';

        return "[{$this->getTipus()}] #{$this->id} - {$this->titol} ({$this->autor}, {$this->anyPublicacio}) - {$estat}";
    }

    //getters
    public function getId(): int{
        return $this->id;
    }

    public function getTitol(): string{
        return $this->titol;
    }

    public function getAutor(): string{
        return $this->autor;
    }

    public function getAnyPublicacio(): int{
        return $this->anyPublicacio;
    }

    public function isDisponible(): bool{
        return $this->disponible;
    }
}
