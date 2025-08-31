<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\Entity;

use App\Domain\Entity;

class Veiculo extends Entity
{
    protected $id;

    protected $placa;

    protected $ano;

    protected $modelo;

    protected $marca;

    protected $cor;

    protected $cliente_id;

    public function __construct(array $dados)
    {
        $this->id         = $dados["id"] ?? null;
        $this->placa      = $dados["placa"] ?? null;
        $this->ano        = $dados["ano"] ?? null;
        $this->modelo     = $dados["modelo"] ?? null;
        $this->marca      = $dados["marca"] ?? null;
        $this->cor        = $dados["cor"] ?? null;
        $this->cliente_id = $dados["cliente_id"] ?? null;
    }
}
