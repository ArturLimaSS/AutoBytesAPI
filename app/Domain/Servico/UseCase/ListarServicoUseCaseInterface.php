<?php

namespace App\Domain\Servico\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarServicoUseCaseInterface
{
    public function execute(): array|LengthAwarePaginator|Collection;
}