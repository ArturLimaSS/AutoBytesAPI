<?php

declare(strict_types = 1);

namespace App\Domain\Avarias\Repository;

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

    public function listar(): array | Collection | LengthAwarePaginator
    {
    }

    public function cadastrar(Avarias $avarias): Avarias
    {
        $avarias_cadastrada = $this->model->create($avarias->toArray());

        return new Avarias($avarias_cadastrada->toArray());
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
