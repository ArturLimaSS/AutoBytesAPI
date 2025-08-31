<?php

namespace App\Domain\Orcamento\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CadastrarOrcamentoUseCaseInterface
{
    public function execute();
}