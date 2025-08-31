<?php

namespace App\Domain\Oficina\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CadastrarOficinaUseCaseInterface
{
    public function execute();
}