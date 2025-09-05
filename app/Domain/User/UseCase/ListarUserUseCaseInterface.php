<?php

declare(strict_types = 1);

namespace App\Domain\User\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarUserUseCaseInterface
{
    public function execute(array $dados): array | LengthAwarePaginator | Collection;
}
