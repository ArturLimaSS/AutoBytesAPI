<?php

namespace App\Domain\Cliente\Repository;

use App\Domain\Cliente\Entity\Cliente;
use App\Domain\Cliente\Repository\ClienteRepositoryInterface;
use App\Models\ClienteModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ClienteRepository implements ClienteRepositoryInterface
{
    // Implementação do repositório de Cliente
    public function __construct(
        protected ClienteModel $model
    ) {
    }

    public function listar(): array|Collection|LengthAwarePaginator
    {
        return [];
    }

    public function cadastrar(Cliente $cliente): Cliente
    {
        $cliente_model = $this->model->create($cliente->toArray());
        return new Cliente($cliente_model->toArray());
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