<?php

declare(strict_types = 1);

namespace App\Domain\Orcamento\DTO;

use App\Abstract\DTO;

class ListarOrcamentoDTO extends DTO
{
    public $id;

    public $cliente_id;

    public $veiculo_id;

    public $oficina_id;

    public $data_prevista;

    public $aprovado;

    public function __construct(array $dados)
    {
        $this->id            = $dados["id"] ?? null;
        $this->cliente_id    = $dados["cliente_id"] ?? null;
        $this->veiculo_id    = $dados["veiculo_id"] ?? null;
        $this->oficina_id    = $dados["oficina_id"] ?? null;
        $this->data_prevista = $dados["data_prevista"] ?? null;
        $this->aprovado      = $dados["aprovado"] ?? null;
    }
}
