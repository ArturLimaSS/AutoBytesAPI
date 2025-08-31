<?php

namespace App\Domain\Avarias\Repository;

use App\Domain\Avarias\Repository\AvariasRepositoryInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AvariasRepository implements AvariasRepositoryInterface
{
    // Implementação do repositório de Avarias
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