<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\UseCase;

interface CadastrarVeiculoUseCaseInterface
{
    public function execute(array $dados);
}
