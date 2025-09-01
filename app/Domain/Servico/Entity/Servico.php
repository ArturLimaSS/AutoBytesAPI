<?php

declare(strict_types = 1);

namespace App\Domain\Servico\Entity;

use App\Domain\Entity;

class Servico extends Entity
{
    protected $id;

    protected $orcamento_id;

    protected $peca;

    protected $preco;

    protected $nome;

    protected $ativo;

    public function __construct(array $dados)
    {
        $this->id           = $dados["id"] ?? null;
        $this->orcamento_id = $dados["orcamento_id"] ?? null;
        $this->peca         = $dados["peca"] ?? null;
        $this->preco        = $dados["preco"] ?? null;
        $this->nome         = $dados["nome"] ?? null;
        $this->ativo        = $dados["ativo"] ?? null;
    }
}
