<?php

declare(strict_types = 1);

namespace App\Domain\Cliente\UseCase;

use App\Domain\Cliente\Entity\Cliente;
use App\Domain\Cliente\Repository\ClienteRepository;

class CadastrarClienteUseCase implements CadastrarClienteUseCaseInterface
{
    public function __construct(protected ClienteRepository $clienteRepository)
    {
    }

    public function execute(array $dados): Cliente
    {
        return $this->clienteRepository->cadastrar(new Cliente($dados));
    }
}
