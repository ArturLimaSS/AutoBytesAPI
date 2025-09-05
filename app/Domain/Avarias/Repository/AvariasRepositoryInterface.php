<?php

declare(strict_types = 1);

namespace App\Domain\Avarias\Repository;

use App\Domain\Avarias\DTO\ListarAvariasDTO;
use App\Domain\Avarias\Entity\Avarias;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AvariasRepositoryInterface
{
    // Métodos esperados para o repositório de Avarias

    public function listar(ListarAvariasDTO $dto): array | Collection | LengthAwarePaginator;

    public function cadastrar(Avarias $avarias): Avarias;

    public function atualizar(Avarias $avarias): Avarias;

    public function excluir(Avarias $avarias): void;

    public function findById($avaria_id);
}
