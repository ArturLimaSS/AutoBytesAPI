<?php

declare(strict_types = 1);

namespace App\Domain\Avarias\Repository;

use App\Domain\Avarias\DTO\ListarAvariasDTO;
use App\Domain\Avarias\Entity\Avarias;

use App\Models\AvariasModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AvariasRepository implements AvariasRepositoryInterface
{
    // Implementação do repositório de Avarias
    public function __construct(protected AvariasModel $model)
    {
    }

    public function listar(ListarAvariasDTO $dto): array | Collection | LengthAwarePaginator
    {
        $query = $this->model->where("ativo", "=", true)->where("oficina_id", "=", oficina()->id);

        if (isset($dto->id)) {
            $query->where("id", "=", $dto->id);
        }

        if (isset($dto->orcamento_id)) {
            $query->where("orcamento_id", "=", $dto->orcamento_id);
        }

        if (isset($dto->oficina_id)) {
            $query->where("oficina_id", "=", $dto->oficina_id);
        }

        if (isset($dto->peca)) {
            $query->where("peca", "=", $dto->peca);
        }

        if (isset($dto->detalhes)) {
            $query->where("detalhes", "=", $dto->detalhes);
        }

        if (isset($dto->ativo)) {
            $query->where("ativo", "=", $dto->ativo);
        }

        return $query->all();
    }

    public function cadastrar(Avarias $avarias): Avarias
    {
        $avarias_cadastrada = $this->model->create($avarias->toArray());

        return new Avarias($avarias_cadastrada->toArray());
    }

    public function atualizar(Avarias $avarias): Avarias
    {
        $avarias_model = $this->findById($avarias->id());
        $avarias_model->update($avarias->toArray());

        return new Avarias($avarias_model->toArray());
    }

    public function excluir(Avarias $avarias): void
    {
        $avarias_model = $this->findById($avarias->id());

        $avarias_model->ativo = false;
        $avarias_model->save();
    }

    public function findById($avarias_id)
    {
        $avarias_model = $this->model->find($avarias_id);

        if (! isset($avarias_model)) {
            throw new \Exception("Avarias não encontrada", 404);
        }

        return $avarias_model;
    }
}
