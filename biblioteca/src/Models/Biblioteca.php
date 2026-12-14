<?php

namespace App\Models;

use App\Interfaces\Reservable;
use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Exceptions\UsuariNoTrobatException;
use DateTime;

class Biblioteca{
    private array $materials= [];

    private array $usuaris= [];

    private array $prestecs= [];

    public function __construct(private string $nom){

    }

    public function getNom(): string{
        return $this->nom;
    }

    //afegir un material.
    public function afegirMaterial(Material $material): void{ //només objectes de tipus Material.
        $this->materials[$material->getId()]= $material;
    }

    //eliminar un material.
    public function eliminarMaterial(int $id): bool{
        if(!isset($this->materials[$id])){
            return false;
        }

        unset($this->materials[$id]); //elimina un elemtn del array.

        return true;
    }

    //buscar un material per ID.
    public function cercarPerId(int $id): ?Material{ //pot retornar un objecte Material.
        return $this->materials[$id] ?? null;
    }

    //buscar materials per títol.
    public function cercarPerTitol(string $titol): array{
        $resultats= [];

        foreach($this->materials as $material){
            if(stripos($material->getTitol(), $titol)!==false){ //busca un text a dins d'un altre.
                $resultats[]= $material;
            }
        }

        return $resultats;
    }

    //buscra materials per autor.
    public function cercarPerAutor(string $autor): array{
        $resultats= [];

        foreach($this->materials as $material){
            if(stripos($material->getAutor(), $autor)!==false){
                $resultats[]= $material;
            }
        }

        return $resultats;
    }

    //llistar materials disponibles.
    public function llistarDisponibles(): array{
        return array_filter($this->materials, fn($material)=> $material->isDisponible()); //permet filtrar elements a l'array.
    }

    //llistar materials prestats.
    public function llistarPrestats(): array{
        return array_filter($this->materials, fn($material)=> !$material->isDisponible());
    }

    //llistar materials per tipus.
    public function llistarPerTipus(string $tipus): array{
        return array_filter($this->materials, fn($material)=> $material->getTipus()===$tipus);
    }

    //afegir un usuari.
    public function afegirUsuari(Usuari $usuari): void{
        $this->usuaris[$usuari->getId()]= $usuari;
    }

    //buscar un usuari per ID o nom.
    public function cercarUsuari(int|string $identificador): ?Usuari{ //pot rebre tant un enter com un string.
        if(is_int($identificador)){
            return $this->usuaris[$identificador] ?? null;
        }

        foreach($this->usuaris as $usuari){
            if(strcasecmp($usuari->getNom(), $identificador)===0){
                return $usuari;
            }
        }

        return null;
    }

    //llistar materials reservats.
    public function llistarReserves(): array{
        return array_filter($this->materials, fn($material)=>
                $material instanceof \App\Interfaces\Reservable //comprova si pertany a una clase amb la mateixa interficie.
                && $material->estaReservat()
        );
    }

    //llistar préstecs actius.
    public function llistarPrestecsActius(): array{
        return array_filter(
            $this->prestecs,
            fn($prestec)=> $prestec->estaActiu()
        );
    }

    //llistar préstecs d'un usuari.
    public function llistarPrestecsUsuari(int $usuariId): array{
        return array_filter(
            $this->prestecs,
            fn($prestec)=>
                $prestec->getUsuari()->getId()===$usuariId
        );
    }

    
    //prestar un material.
    public function prestarMaterial(int $materialId, int $usuariId, ?DateTime $dataPrestec = null): Prestec{
        //comprovem que existeixi el material.
        $material= $this->cercarPerId($materialId);

        if($material===null){
            throw new MaterialNoTrobatException("No existeix el material amb ID $materialId.");
        }

        //comprovem que existeixi l'usuari.
        $usuari= $this->usuaris[$usuariId] ?? null;

        if($usuari===null){
            throw new UsuariNoTrobatException("No existeix l'usuari amb ID $usuariId.");
        }

        //comprovem si el material està reservat.
        if($material instanceof Reservable && $material->estaReservat()){

            //si està reservat per un altre usuari, no es pot prestar.
            if($material->getUsuariReserva() !== $usuari->getNom()){
                throw new MaterialNoDisponibleException($materialId, 'El material està reservat per un altre usuari.');
            }

            //si la reserva és del mateix usuari, la cancel·lem.
            $material->cancelarReserva();
        }

        //comprovem si el material està disponible.
        if(!$material->prestar()){
            throw new MaterialNoDisponibleException($materialId, 'El material ja està prestat.');
        }

        //creem el préstec.
        $prestec= new Prestec(
            $material,
            $usuari,
            14,
            $dataPrestec
        );

        //guardem el préstec a la biblioteca i a l'usuari.
        $this->prestecs[]= $prestec;

        $usuari->afegirPrestec($material);

        //afegim una notificació.
        $usuari->afegirNotificacio('Préstec realitzat correctament.');

        return $prestec;
    }


    //retornar un material.
    public function retornarMaterial(int $materialId): float{
        $material= $this->cercarPerId($materialId);

        if($material===null){
            throw new MaterialNoTrobatException("No existeix el material amb ID $materialId.");
        }

        //busquem el préstec actiu del material.
        foreach($this->prestecs as $prestec){
            if($prestec->getMaterial()->getId()===$materialId && $prestec->estaActiu()){
                //tanquem el préstec.
                $prestec->retornar();

                //tornem a marcar el material com a disponible.
                $material->retornar();

                //calculem la multa.
                $multa= $prestec->calcularMulta();

                //actualitzem les dades de l'usuari.
                $usuari= $prestec->getUsuari();

                $usuari->eliminarPrestec($materialId);

                $usuari->afegirNotificacio('Material retornat correctament.');

                return $multa;
            }
        }

        throw new MaterialNoPrestatException("El material amb ID $materialId no està prestat.");
    }

    public function llistarUsuaris(): array{
        return $this->usuaris;
    }
}
