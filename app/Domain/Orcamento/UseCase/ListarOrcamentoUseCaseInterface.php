<?php

declare(strict_types = 1);

namespace App\Domain\Orcamento\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarOrcamentoUseCaseInterface
{
    public function execute(array $dados): array | LengthAwarePaginator | Collection;
}
