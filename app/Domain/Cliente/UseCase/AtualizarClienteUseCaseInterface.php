<?php

namespace App\Domain\Cliente\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AtualizarClienteUseCaseInterface
{
    public function execute();
}