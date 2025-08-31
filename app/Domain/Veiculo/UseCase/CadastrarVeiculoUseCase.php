<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\UseCase;

use App\Domain\Veiculo\Entity\Veiculo;
use App\Domain\Veiculo\Repository\VeiculoRepository;

class CadastrarVeiculoUseCase implements CadastrarVeiculoUseCaseInterface
{
    public function __construct(
        protected VeiculoRepository $veiculoRepository
    ) {
    }

    public function execute(array $dados)
    {
        return $this->veiculoRepository->cadastrar(new Veiculo($dados));
    }
}
