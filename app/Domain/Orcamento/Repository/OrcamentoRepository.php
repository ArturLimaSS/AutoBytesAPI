<?php

declare(strict_types = 1);

namespace App\Domain\Orcamento\Repository;

use App\Domain\Orcamento\Entity\Orcamento;

use App\Models\OrcamentoModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class OrcamentoRepository implements OrcamentoRepositoryInterface
{
    // Implementação do repositório de Orcamento
    public function __construct(protected OrcamentoModel $model)
    {
    }

    public function listar(array $dados): array | Collection | LengthAwarePaginator
    {
    }

    public function cadastrar(Orcamento $orcamento)
    {
        $orcamento_cadastrado = $this->model->create($orcamento->toArray());

        return new Orcamento($orcamento_cadastrado->toArray());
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
