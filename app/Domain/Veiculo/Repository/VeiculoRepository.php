<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\Repository;

use App\Domain\Veiculo\DTO\ListarVeiculoDTO;
use App\Domain\Veiculo\Entity\Veiculo;

use App\Models\VeiculoModel;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class VeiculoRepository implements VeiculoRepositoryInterface
{
    // Implementação do repositório de Veiculo
    public function __construct(protected VeiculoModel $model)
    {
    }

    public function listar(ListarVeiculoDTO $dto): array | Collection | LengthAwarePaginator
    {
        $query = $this->model->where("ativo", "=", true)->where("oficina_id", "=", oficina()->id);

        if (isset($dto->id)) {
            $query->where("id", "=", $dto->id);
        }

        if (isset($dto->placa)) {
            $query->where("placa", "=", $dto->placa);
        }

        if (isset($dto->ano)) {
            $query->where("ano", "=", $dto->ano);
        }

        if (isset($dto->modelo)) {
            $query->where("modelo", "=", $dto->modelo);
        }

        if (isset($dto->marca)) {
            $query->where("marca", "=", $dto->marca);
        }

        if (isset($dto->cliente_id)) {
            $query->where("cliente_id", "=", $dto->cliente_id);
        }

        return $query->get();
    }

    public function cadastrar(Veiculo $veiculo): Veiculo
    {
        $veiculo_model = $this->model->create(attributes: $veiculo->toArray());

        return new Veiculo($veiculo_model->toArray());
    }

    public function atualizar(Veiculo $veiculo): Veiculo
    {
        $veiculo_model = $this->findById($veiculo->id());
        $veiculo_model->update($veiculo->toArray());

        return new Veiculo($veiculo_model->toArray());
    }

    public function excluir($veiculo_id): void
    {
        $veiculo_model = $this->findById($veiculo_id);

        $veiculo_model->update(["ativo" => false]);
    }

    public function findById($veiculo_id): Collection | VeiculoModel
    {
        $veiculo_model = $this->model->find($veiculo_id);

        if (! isset($veiculo_model)) {
            throw new Exception("Veículo não encontrado", 404);
        }

        return $veiculo_model;
    }
}
