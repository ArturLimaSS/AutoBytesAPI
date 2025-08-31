<?php

namespace App\Domain\Cliente\Repository;

use App\Domain\Cliente\Entity\Cliente;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ClienteRepositoryInterface
{
    // Métodos esperados para o repositório de Cliente

    public function listar(): array|Collection|LengthAwarePaginator;

    public function cadastrar(Cliente $cliente): Cliente;

    public function atualizar();

    public function excluir(): void;

    public function findById();
}