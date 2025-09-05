<?php

declare(strict_types = 1);

namespace App\Domain\Cliente\DTO;

use App\Abstract\DTO;

class ListarClienteDTO extends DTO
{
    public $id;

    public $cliente_nome;

    public $oficina_id;

    public $cpf;

    public $telefone;

    public $email;

    public $cep;

    public $rua;

    public $numero;

    public $bairro;

    public $cidade;

    public $estado;

    public $ativo;

    public function __construct(array $dados)
    {
        $this->id           = $dados["id"] ?? null;
        $this->cliente_nome = $dados["cliente_nome"] ?? null;
        $this->oficina_id   = $dados["oficina_id"] ?? null;
        $this->cpf          = $dados["cpf"] ?? null;
        $this->telefone     = $dados["telefone"] ?? null;
        $this->email        = $dados["email"] ?? null;
        $this->cep          = $dados["cep"] ?? null;
        $this->rua          = $dados["rua"] ?? null;
        $this->numero       = $dados["numero"] ?? null;
        $this->bairro       = $dados["bairro"] ?? null;
        $this->cidade       = $dados["cidade"] ?? null;
        $this->estado       = $dados["estado"] ?? null;
        $this->ativo        = $dados["ativo"] ?? true;
    }
}
