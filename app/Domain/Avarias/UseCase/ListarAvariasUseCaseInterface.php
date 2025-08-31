<?php

namespace App\Domain\Avarias\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarAvariasUseCaseInterface
{
    public function execute(): array|LengthAwarePaginator|Collection;
}