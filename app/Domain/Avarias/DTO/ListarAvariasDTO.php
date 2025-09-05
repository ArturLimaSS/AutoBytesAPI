<?php

declare(strict_types = 1);

namespace App\Domain\Avarias\DTO;

use App\Abstract\DTO;

class ListarAvariasDTO extends DTO
{
    public $id;

    public $orcamento_id;

    public $oficina_id;

    public $peca;

    public $detalhes;

    public $ativo;

    public function __construct(array $dados)
    {
        $this->id           = $dados["id"] ?? null;
        $this->orcamento_id = $dados["orcamento_id"] ?? null;
        $this->oficina_id   = $dados["oficina_id"] ?? null;
        $this->peca         = $dados["peca"] ?? null;
        $this->detalhes     = $dados["detalhes"] ?? null;
        $this->ativo        = $dados["ativo"] ?? true;
    }
}
