<?php

namespace App\Domain\User\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CadastrarUserUseCaseInterface
{
    public function execute();
}