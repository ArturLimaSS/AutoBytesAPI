<?php

namespace App\Domain\Oficina\UseCase;

use App\Domain\Oficina\UseCase\ListarOficinaUseCaseInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarOficinaUseCase implements ListarOficinaUseCaseInterface
{
    public function __construct(){}
    public function execute():array|LengthAwarePaginator|Collection
    {
        // Implementar Método de listagem de ListarOficinaUseCase
        return [];
    }
}