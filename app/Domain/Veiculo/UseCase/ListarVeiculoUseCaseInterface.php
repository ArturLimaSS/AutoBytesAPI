<?php

namespace App\Domain\Veiculo\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarVeiculoUseCaseInterface
{
    public function execute(): array|LengthAwarePaginator|Collection;
}