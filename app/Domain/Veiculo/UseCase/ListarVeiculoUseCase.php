<?php

namespace App\Domain\Veiculo\UseCase;

use App\Domain\Veiculo\UseCase\ListarVeiculoUseCaseInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarVeiculoUseCase implements ListarVeiculoUseCaseInterface
{
    public function __construct(){}
    public function execute():array|LengthAwarePaginator|Collection
    {
        // Implementar Método de listagem de ListarVeiculoUseCase
        return [];
    }
}