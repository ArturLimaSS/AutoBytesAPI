<?php

namespace App\Domain\Oficina\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AtualizarOficinaUseCaseInterface
{
    public function execute();
}