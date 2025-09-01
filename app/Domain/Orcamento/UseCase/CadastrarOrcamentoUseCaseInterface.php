<?php

declare(strict_types = 1);

namespace App\Domain\Orcamento\UseCase;

use App\Domain\Orcamento\Entity\Orcamento;

interface CadastrarOrcamentoUseCaseInterface
{
    public function execute(array $dados): Orcamento;
}
