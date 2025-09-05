<?php

declare(strict_types = 1);

namespace App\Domain\User\Repository;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class UserRepository implements UserRepositoryInterface
{
    // Implementação do repositório de User
    public function __construct(
        protected User $model
    ) {
    }

    public function listar(array $dados): array | Collection | LengthAwarePaginator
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

    public function find(array $dados)
    {
        $user = $this->model->where("email", "=", $dados["email"])->first();

        return $user;
    }
}
