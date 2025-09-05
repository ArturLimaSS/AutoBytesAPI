<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\Repository;

use App\Domain\Veiculo\DTO\ListarVeiculoDTO;
use App\Domain\Veiculo\Entity\Veiculo;
use App\Models\VeiculoModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface VeiculoRepositoryInterface
{
    // Métodos esperados para o repositório de Veiculo

    public function listar(ListarVeiculoDTO $dto): array | Collection | LengthAwarePaginator;

    public function cadastrar(Veiculo $veiculo): Veiculo;

    public function atualizar(Veiculo $veiculo): Veiculo;

    public function excluir(string | int $veiculo_id): void;

    public function findById(string | int $veiculo_id): Collection|VeiculoModel;
}
