<?php

namespace App\Domain\User\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ExcluirUserUseCaseInterface
{
    public function execute();
}