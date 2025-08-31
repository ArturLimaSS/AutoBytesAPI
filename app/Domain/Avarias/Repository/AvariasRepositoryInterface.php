<?php

namespace App\Domain\Avarias\Repository;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AvariasRepositoryInterface
{
    // Métodos esperados para o repositório de Avarias

    public function listar(): array|Collection|LengthAwarePaginator;

    public function cadastrar();

    public function atualizar();

    public function excluir(): void;

    public function findById();
}