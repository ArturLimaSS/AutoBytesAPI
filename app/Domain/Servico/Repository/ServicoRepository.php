<?php

declare(strict_types = 1);

namespace App\Domain\Servico\Repository;

use App\Domain\Servico\DTO\ListarServicoDTO;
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

    public function listar(ListarServicoDTO $dto): array | Collection | LengthAwarePaginator
    {
        $query = $this->model->where("ativo", "=", true)->where("oficina_id", "=", oficina()->id);

        if (isset($dto->id)) {
            $query->where("id", "=", $dto->id);
        }

        if (isset($dto->orcamento_id)) {
            $query->where("orcamento_id", "=", $dto->orcamento_id);
        }

        if (isset($dto->peca)) {
            $query->where("peca", "=", $dto->peca);
        }

        if (isset($dto->preco)) {
            $query->where("preco", "=", $dto->preco);
        }

        if (isset($dto->nome)) {
            $query->where("nome", "=", $dto->nome);
        }

        if (isset($dto->ativo)) {
            $query->where("ativo", "=", $dto->ativo);
        }

        return $query->all();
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
