<?php

namespace App\Domain\Oficina\Repository;

use App\Domain\Oficina\Repository\OficinaRepositoryInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class OficinaRepository implements OficinaRepositoryInterface
{
    // Implementação do repositório de Oficina
    public function __construct(){}

    public function listar(): array|Collection|LengthAwarePaginator
    {
    }

    public function cadastrar()
    {
    }

    public function atualizar()
    {
    }

    public function excluir(): void 
    {
    }

    public function findById()
    {
    }
}