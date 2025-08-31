<?php

namespace App\Domain\User\UseCase;

use App\Domain\User\UseCase\ListarUserUseCaseInterface;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarUserUseCase implements ListarUserUseCaseInterface
{
    public function __construct(){}
    public function execute():array|LengthAwarePaginator|Collection
    {
        // Implementar Método de listagem de ListarUserUseCase
        return [];
    }
}