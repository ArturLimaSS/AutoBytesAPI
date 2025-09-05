<?php

declare(strict_types = 1);

namespace App\Domain\Cliente\Repository;

use App\Domain\Cliente\Entity\Cliente;
use App\Domain\Veiculo\DTO\ListarVeiculoDTO;
use App\Models\ClienteModel;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ClienteRepository implements ClienteRepositoryInterface
{
    // Implementação do repositório de Cliente
    public function __construct(
        protected ClienteModel $model
    ) {
    }

    public function listar(ListarVeiculoDTO $dto): array | Collection | LengthAwarePaginator
    {
        $query = $this->model->where("ativo", "=", true)->where("oficina_id", "=", oficina()->id);

        if (isset($dto->id)) {
            $query->where("id", "=", $dto->id);
        }

        if (isset($dto->cliente_nome)) {
            $query->where("cliente_nome", "=", $dto->cliente_nome);
        }

        if (isset($dto->oficina_id)) {
            $query->where("oficina_id", "=", $dto->oficina_id);
        }

        if (isset($dto->cpf)) {
            $query->where("cpf", "=", $dto->cpf);
        }

        if (isset($dto->telefone)) {
            $query->where("telefone", "=", $dto->telefone);
        }

        if (isset($dto->email)) {
            $query->where("email", "=", $dto->email);
        }

        if (isset($dto->cep)) {
            $query->where("cep", "=", $dto->cep);
        }

        if (isset($dto->rua)) {
            $query->where("rua", "=", $dto->rua);
        }

        if (isset($dto->numero)) {
            $query->where("numero", "=", $dto->numero);
        }

        if (isset($dto->bairro)) {
            $query->where("bairro", "=", $dto->bairro);
        }

        if (isset($dto->cidade)) {
            $query->where("cidade", "=", $dto->cidade);
        }

        if (isset($dto->estado)) {
            $query->where("estado", "=", $dto->estado);
        }

        if (isset($dto->ativo)) {
            $query->where("ativo", "=", $dto->ativo);
        }

        return $query->all();
    }

    public function cadastrar(Cliente $cliente): Cliente
    {
        $cliente_model = $this->model->create($cliente->toArray());

        return new Cliente($cliente_model->toArray());
    }

    public function atualizar(Cliente $cliente): Cliente
    {
        $cliente_model = $this->findById($cliente->id());
        $cliente_model->update($cliente->toArray());

        return new Cliente($cliente_model->toArray());
    }

    public function excluir(Cliente $cliente): void
    {
        $cliente_model        = $this->findById($cliente->id());
        $cliente_model->ativo = false;
        $cliente_model->save();
    }

    public function findById($cliente_id): ClienteModel | Collection
    {
        $cliente_model = $this->model->find($cliente_id);

        if (! isset($cliente_model)) {
            throw new Exception("Cliente não encontrado", 404);
        }

        return $cliente_model;
    }
}
