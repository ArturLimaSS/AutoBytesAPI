<?php

declare(strict_types = 1);

namespace App\Domain\Servico\DTO;

use App\Abstract\DTO;

class ListarServicoDTO extends DTO
{
    public $id;

    public $orcamento_id;

    public $peca;

    public $preco;

    public $nome;

    public $ativo;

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
