<?php

namespace App\Domain\Oficina\Entity;

use App\Domain\Entity;

class Oficina extends Entity
{
    protected ?int $id;
    protected ?string $nome;
    protected ?string $documento;
    protected ?string $cep;
    protected ?string $rua;
    protected ?string $numero;
    protected ?string $bairro;
    protected ?string $cidade;
    protected ?string $uf;
    protected ?bool $ativo;

    public function __construct(
        array $dados
    ) {
        $this->id = isset($dados["id"]) ? $dados["id"] : null;
        $this->nome = isset($dados["nome"]) ? $dados["nome"] : null;
        $this->documento = isset($dados["documento"]) ? $dados["documento"] : null;
        $this->cep = isset($dados["cep"]) ? $dados["cep"] : null;
        $this->rua = isset($dados["rua"]) ? $dados["rua"] : null;
        $this->numero = isset($dados["numero"]) ? $dados["numero"] : null;
        $this->bairro = isset($dados["bairro"]) ? $dados["bairro"] : null;
        $this->cidade = isset($dados["cidade"]) ? $dados["cidade"] : null;
        $this->uf = isset($dados["uf"]) ? $dados["uf"] : null;
        $this->ativo = isset($dados["ativo"]) ? $dados["ativo"] : true;
    }
}