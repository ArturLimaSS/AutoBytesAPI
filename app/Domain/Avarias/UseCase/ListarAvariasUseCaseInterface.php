<?php

declare(strict_types = 1);

namespace App\Domain\Avarias\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarAvariasUseCaseInterface
{
    public function execute(array $dados): array | LengthAwarePaginator | Collection;
}
