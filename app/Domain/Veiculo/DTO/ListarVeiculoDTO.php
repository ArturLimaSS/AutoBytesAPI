<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\DTO;

use App\Abstract\DTO;

class ListarVeiculoDTO extends DTO
{
    public string $id;

    public string $placa;

    public string $ano;

    public string $modelo;

    public string $marca;

    public string $cliente_id;

    public function __construct(array $dados)
    {
        $this->id         = $dados["id"] ?? null;
        $this->placa      = $dados["placa"] ?? null;
        $this->ano        = $dados["ano"] ?? null;
        $this->modelo     = $dados["modelo"] ?? null;
        $this->marca      = $dados["marca"] ?? null;
        $this->cliente_id = $dados["cliente_id"] ?? null;
    }
}
