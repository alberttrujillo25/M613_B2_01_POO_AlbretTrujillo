<?php

namespace App\Traits;

trait Auditoria{
    private array $historial= [];

    public function registrarAccio(string $accio, string $detalls = ''): void{ //afageix acció al historial.
        $this->historial[]= [
            'data'=> date('Y-m-d H:i:s'),
            'accio'=> $accio,
            'detalls'=> $detalls
        ];
    }

    public function obtenirHistorial(): array{ 
        return $this->historial;
    }

    public function obtenirUltimaAccio(): ?array{ //retorna les accions.
        if(empty($this->historial)){
            return null;
        }

        return end($this->historial);
    }

    public function netejarHistorial(): void{ //buida el historial.
        $this->historial= [];
    }
}

