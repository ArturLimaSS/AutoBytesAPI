<?php

namespace App\Domain\Orcamento\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarOrcamentoUseCaseInterface
{
    public function execute(): array|LengthAwarePaginator|Collection;
}