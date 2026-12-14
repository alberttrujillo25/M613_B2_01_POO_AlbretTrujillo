<?php

namespace App\Exceptions;

use Exception;

class MaterialNoDisponibleException extends Exception{
    private int $materialId;

    public function __construct(int $materialId, string $missatge= 'El material no està disponible.'){
        $this->materialId= $materialId;

        parent::__construct($missatge);
    }

    public function getMaterialId(): int{
        return $this->materialId;
    }

    public function __toString(): string{
        return "Material #{$this->materialId}: {$this->message}";
    }
}
