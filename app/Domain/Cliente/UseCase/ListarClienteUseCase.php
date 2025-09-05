<?php

declare(strict_types = 1);

namespace App\Domain\Cliente\UseCase;

use App\Domain\Cliente\Repository\ClienteRepository;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarClienteUseCase implements ListarClienteUseCaseInterface
{
    public function __construct(protected ClienteRepository $clienteRepository)
    {
    }

    public function execute(array $dados): array | LengthAwarePaginator | Collection
    {
        $lista_cliente = $this->clienteRepository->listar($dados);

        return ["lista_cliente" => $lista_cliente];
    }
}
