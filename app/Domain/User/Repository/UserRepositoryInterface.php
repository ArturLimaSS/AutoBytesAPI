<?php

declare(strict_types = 1);

namespace App\Domain\User\Repository;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UserRepositoryInterface
{
    // Métodos esperados para o repositório de User

    public function listar(array $dados): array | Collection | LengthAwarePaginator;

    public function cadastrar();

    public function atualizar();

    public function excluir(): void;

    public function findById();

    public function find(array $dados);
}
