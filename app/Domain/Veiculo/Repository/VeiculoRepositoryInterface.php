<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\Repository;

use App\Domain\Veiculo\Entity\Veiculo;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface VeiculoRepositoryInterface
{
    // Métodos esperados para o repositório de Veiculo

    public function listar(): array | Collection | LengthAwarePaginator;

    public function cadastrar(Veiculo $veiculo): Veiculo;

    public function atualizar();

    public function excluir(): void;

    public function findById();
}
