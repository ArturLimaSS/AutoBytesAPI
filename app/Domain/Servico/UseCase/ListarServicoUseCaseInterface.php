<?php

declare(strict_types = 1);

namespace App\Domain\Servico\UseCase;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ListarServicoUseCaseInterface
{
    public function execute(array $dados): array | LengthAwarePaginator | Collection;
}
