<?php

namespace App\Domain\Cliente\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ExcluirClienteUseCaseInterface
{
    public function execute();
}