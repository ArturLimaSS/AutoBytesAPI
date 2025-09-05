<?php

declare(strict_types = 1);

namespace App\Domain\Cliente\Repository;

use App\Domain\Cliente\Entity\Cliente;
use App\Domain\Veiculo\DTO\ListarVeiculoDTO;
use App\Models\ClienteModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ClienteRepositoryInterface
{
    // Métodos esperados para o repositório de Cliente

    public function listar(ListarVeiculoDTO $dto): array | Collection | LengthAwarePaginator;

    public function cadastrar(Cliente $cliente): Cliente;

    public function atualizar(Cliente $cliente): Cliente;

    public function excluir(Cliente $cliente): void;

    public function findById($cliente_id): ClienteModel | Collection;
}
