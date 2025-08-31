<?php

namespace App\Domain\Veiculo\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ExcluirVeiculoUseCaseInterface
{
    public function execute();
}