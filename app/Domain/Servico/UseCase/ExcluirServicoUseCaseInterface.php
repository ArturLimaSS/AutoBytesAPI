<?php

namespace App\Domain\Servico\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ExcluirServicoUseCaseInterface
{
    public function execute();
}