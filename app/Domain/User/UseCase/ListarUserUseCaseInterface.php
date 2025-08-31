<?php

namespace App\Domain\User\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarUserUseCaseInterface
{
    public function execute(): array|LengthAwarePaginator|Collection;
}