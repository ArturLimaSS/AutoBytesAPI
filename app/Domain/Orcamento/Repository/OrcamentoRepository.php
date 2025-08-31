<?php

namespace App\Domain\Orcamento\Repository;

use App\Domain\Orcamento\Repository\OrcamentoRepositoryInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class OrcamentoRepository implements OrcamentoRepositoryInterface
{
    // Implementação do repositório de Orcamento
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