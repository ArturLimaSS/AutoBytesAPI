<?php

namespace App\Domain\Orcamento\UseCase;

use App\Domain\Orcamento\UseCase\ListarOrcamentoUseCaseInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarOrcamentoUseCase implements ListarOrcamentoUseCaseInterface
{
    public function __construct(){}
    public function execute():array|LengthAwarePaginator|Collection
    {
        // Implementar Método de listagem de ListarOrcamentoUseCase
        return [];
    }
}