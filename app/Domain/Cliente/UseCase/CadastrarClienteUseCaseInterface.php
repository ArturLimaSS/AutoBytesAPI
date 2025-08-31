<?php

namespace App\Domain\Cliente\UseCase;

use App\Domain\Cliente\Entity\Cliente;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CadastrarClienteUseCaseInterface
{
    public function execute(array $dados): Cliente;
}