<?php

declare(strict_types = 1);

namespace App\Domain\Oficina\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarOficinaUseCaseInterface
{
    public function execute(array $dados): array | LengthAwarePaginator | Collection;
}
