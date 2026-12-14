<?php

namespace App\Traits;

trait GestioReserves{
    private ?string $usuariReserva= null; //guarda nom usuari.

    public function reservar(string $nomUsuari): bool{ //comprova que no hi hagi ja una reserva.
        if ($this->usuariReserva!==null){
            return false;
        }

        $nomUsuari= trim($nomUsuari);

        if($nomUsuari===''){
            return false;
        }

        $this->usuariReserva= $nomUsuari;

        $this->registrarAccio('reservat', $nomUsuari);

        return true;
    }

    public function cancelarReserva(): bool{ //esborra reserva existent.
        if($this->usuariReserva===null){
            return false;
        }

        $nomUsuari= $this->usuariReserva;

        $this->usuariReserva= null;

        $this->registrarAccio('reserva_cancel·lada', $nomUsuari);

        return true;
    }

    public function estaReservat(): bool{ //retorna T/F.
        return $this->usuariReserva!==null;
    }

    public function getUsuariReserva(): ?string{ //retorna nom usuari.
        return $this->usuariReserva;
    }
}
