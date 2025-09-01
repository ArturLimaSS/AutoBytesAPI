<?php

declare(strict_types = 1);

namespace App\Domain\Orcamento\Entity;

use App\Domain\Entity;

class Orcamento extends Entity
{
    protected $id;

    protected $cliente_id;

    protected $veiculo_id;

    protected $oficina_id;

    protected $data_prevista;

    protected $aprovado;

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
