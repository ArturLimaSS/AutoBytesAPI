<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\UseCase;

use App\Domain\Veiculo\Repository\VeiculoRepository;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ListarVeiculoUseCase implements ListarVeiculoUseCaseInterface
{
    public function __construct(protected VeiculoRepository $veiculoRepository)
    {
    }

    public function execute(array $dados): array | LengthAwarePaginator | Collection
    {
        $lista_veiculos = $this->veiculoRepository->listar($dados);

        return ["lista_veiculos" => $lista_veiculos];
    }
}
