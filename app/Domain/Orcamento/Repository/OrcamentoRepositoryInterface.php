<?php

namespace App\Domain\Orcamento\Repository;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface OrcamentoRepositoryInterface
{
    // Métodos esperados para o repositório de Orcamento

    public function listar(): array|Collection|LengthAwarePaginator;

    public function cadastrar();

    public function atualizar();

    public function excluir(): void;

    public function findById();
}