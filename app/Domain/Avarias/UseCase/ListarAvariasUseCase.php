<?php

namespace App\Domain\Avarias\UseCase;

use App\Domain\Avarias\UseCase\ListarAvariasUseCaseInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarAvariasUseCase implements ListarAvariasUseCaseInterface
{
    public function __construct(){}
    public function execute():array|LengthAwarePaginator|Collection
    {
        // Implementar Método de listagem de ListarAvariasUseCase
        return [];
    }
}