<?php

declare(strict_types = 1);

namespace App\Domain\Cliente\Entity;

use App\Domain\Entity;

class Cliente extends Entity
{
    protected ?int $id;

    protected string $cliente_nome;

    protected ?int $oficina_id;

    protected ?string $cpf;

    protected ?string $telefone;

    protected ?string $email;

    protected ?string $cep;

    protected ?string $rua;

    protected ?string $numero;

    protected ?string $bairro;

    protected ?string $cidade;

    protected ?string $estado;

    protected ?bool $ativo;

    public function __construct(
        array $dados
    ) {
        $this->id           = $dados["id"] ?? null;
        $this->cliente_nome = $dados["cliente_nome"] ?? null;
        $this->oficina_id   = $dados["oficina_id"] ?? 1;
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

    public function id()
    {
        return $this->id;
    }

    public function cliente_nome()
    {
        return $this->cliente_nome;
    }

    public function oficina_id()
    {
        return $this->oficina_id;
    }

    public function cpf()
    {
        return $this->cpf;
    }

    public function telefone()
    {
        return $this->telefone;
    }

    public function email()
    {
        return $this->email;
    }

    public function cep()
    {
        return $this->cep;
    }

    public function rua()
    {
        return $this->rua;
    }

    public function numero()
    {
        return $this->numero;
    }

    public function bairro()
    {
        return $this->bairro;
    }

    public function cidade()
    {
        return $this->cidade;
    }

    public function estado()
    {
        return $this->estado;
    }

    public function ativo()
    {
        return $this->ativo;
    }
}
