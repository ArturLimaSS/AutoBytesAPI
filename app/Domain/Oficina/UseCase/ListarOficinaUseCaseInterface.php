<?php

namespace App\Domain\Oficina\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarOficinaUseCaseInterface
{
    public function execute(): array|LengthAwarePaginator|Collection;
}