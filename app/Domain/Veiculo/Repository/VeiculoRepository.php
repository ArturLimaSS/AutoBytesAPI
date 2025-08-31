<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\Repository;

use App\Domain\Veiculo\Entity\Veiculo;

use App\Models\VeiculoModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class VeiculoRepository implements VeiculoRepositoryInterface
{
    // Implementação do repositório de Veiculo
    public function __construct(protected VeiculoModel $model)
    {
    }

    public function listar(): array | Collection | LengthAwarePaginator
    {
        return [];
    }

    public function cadastrar(Veiculo $veiculo): Veiculo
    {
        $veiculo_model = $this->model->create(attributes: $veiculo->toArray());

        return new Veiculo($veiculo_model->toArray());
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
