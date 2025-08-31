<?php

namespace App\Domain\Cliente\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarClienteUseCaseInterface
{
    public function execute(): array|LengthAwarePaginator|Collection;
}