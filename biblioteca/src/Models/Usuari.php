<?php

namespace App\Models;

use App\Exceptions\EmailInvalidException;
use DateTime;
use LogicException;

class Usuari{
    private array $materialsPrestats= [];

    private DateTime $dataRegistre;

    private array $notificacions= [];

    public function __construct(private int $id, private string $nom, private string $email){
        if(!$this->validarEmail($email)){
            throw new EmailInvalidException(
                'El correu electrònic no és vàlid.'
            );
        }

        $this->dataRegistre= new DateTime();
    }

    //validar correu electrònic.
    private function validarEmail(string $email): bool{
        return filter_var($email, FILTER_VALIDATE_EMAIL)!==false;
    }

    //mètode màgic __get.
    public function __get(string $propietat): mixed{ //permet accedir a propietats privades fora de la classe.
        return match ($propietat){
            'id'=> $this->id,
            'nom'=> $this->nom,
            'email'=> $this->email,
            'dataRegistre'=> $this->dataRegistre,
            default=> null
        };
    }

    //mètode màgic __set.
    public function __set(string $propietat, mixed $valor): void{ //permet modificar el correu.
        if($propietat!=='email'){
            throw new LogicException(
                "No es pot modificar la propietat: $propietat"
            );
        }

        if(!is_string($valor) || !$this->validarEmail($valor)){
            throw new EmailInvalidException(
                'El correu electrònic no és vàlid.'
            );
        }

        $this->email= $valor;
    }

    //serialitzar l'objecte sense les notificacions.
    public function __sleep(): array{ //indica les propietats que volem guardar.
        return [
            'id',
            'nom',
            'email',
            'materialsPrestats',
            'dataRegistre'
        ];
    }

    //recuperar l'objecte després de deserialitzar-lo.
    public function __wakeup(): void{ //s'executa al recuperar l'objecte. 
        $this->notificacions= [];
    }

    // Convertir l'objecte a text
    public function __toString(): string{
        return "{$this->nom} <{$this->email}> - "
            . $this->getNumeroMaterialsPrestats()
            . " préstecs";
    }

    //afegir un material prestat.
    public function afegirPrestec(Material $material): void{
        $this->materialsPrestats[$material->getId()]= $material;
    }

    //eliminar un material prestat.
    public function eliminarPrestec(int $materialId): void{
        unset($this->materialsPrestats[$materialId]);
    }

    //obtenir els materials prestats.
    public function getMaterialsPrestats(): array{
        return $this->materialsPrestats;
    }

    //obtenir el nombre de materials prestats.
    public function getNumeroMaterialsPrestats(): int{
        return count($this->materialsPrestats);
    }

    //afegir una notificació.
    public function afegirNotificacio(string $missatge): void{
        $this->notificacions[]= $missatge;
    }

    //obtenir i buidar les notificacions.
    public function obtenirNotificacions(): array{
        $notificacions= $this->notificacions;

        $this->notificacions= [];

        return $notificacions;
    }
    
    //getters necessaris per a Biblioteca.
    public function getId(): int{
        return $this->id;
    }

    public function getNom(): string{
        return $this->nom;
    }
}
