<?php

namespace App\Domain\Servico\UseCase;

use App\Domain\Servico\UseCase\ListarServicoUseCaseInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarServicoUseCase implements ListarServicoUseCaseInterface
{
    public function __construct(){}
    public function execute():array|LengthAwarePaginator|Collection
    {
        // Implementar Método de listagem de ListarServicoUseCase
        return [];
    }
}