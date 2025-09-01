<?php

declare(strict_types = 1);

namespace App\Domain\Servico\Repository;

use App\Domain\Servico\Entity\Servico;

use App\Models\ServicoModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ServicoRepository implements ServicoRepositoryInterface
{
    // Implementação do repositório de Servico
    public function __construct(protected ServicoModel $model)
    {
    }

    public function listar(): array | Collection | LengthAwarePaginator
    {
    }

    public function cadastrar(Servico $servico): Servico
    {
        $servico_model = $this->model->create($servico->toArray());

        return new Servico($servico_model->toArray());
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
