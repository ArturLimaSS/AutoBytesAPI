<?php

namespace App\Domain\Cliente\UseCase;

use App\Domain\Cliente\UseCase\ListarClienteUseCaseInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarClienteUseCase implements ListarClienteUseCaseInterface
{
    public function __construct(){}
    public function execute():array|LengthAwarePaginator|Collection
    {
        // Implementar Método de listagem de ListarClienteUseCase
        return [];
    }
}