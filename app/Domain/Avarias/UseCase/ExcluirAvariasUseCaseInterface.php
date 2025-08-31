<?php

namespace App\Domain\Avarias\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ExcluirAvariasUseCaseInterface
{
    public function execute();
}