<?php

namespace App\Domain\Servico\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CadastrarServicoUseCaseInterface
{
    public function execute();
}