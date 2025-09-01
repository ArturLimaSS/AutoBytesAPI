<?php

declare(strict_types = 1);

namespace App\Domain\Avarias\Entity;

use App\Domain\Entity;

class Avarias extends Entity
{
    protected $id;

    protected $orcamento_id;

    protected $oficina_id;

    protected $peca;

    protected $detalhes;

    protected $ativo;

    public function __construct(array $dados)
    {
        $this->id           = $dados["id"] ?? null;
        $this->orcamento_id = $dados["orcamento_id"] ?? null;
        $this->oficina_id   = $dados["oficina_id"] ?? null;
        $this->peca         = $dados["peca"] ?? null;
        $this->detalhes     = $dados["detalhes"] ?? null;
        $this->ativo        = $dados["ativo"] ?? null;
    }
}
