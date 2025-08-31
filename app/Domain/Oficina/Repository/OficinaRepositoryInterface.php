<?php

namespace App\Domain\Oficina\Repository;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface OficinaRepositoryInterface
{
    // Métodos esperados para o repositório de Oficina

    public function listar(): array|Collection|LengthAwarePaginator;

    public function cadastrar();

    public function atualizar();

    public function excluir(): void;

    public function findById();
}