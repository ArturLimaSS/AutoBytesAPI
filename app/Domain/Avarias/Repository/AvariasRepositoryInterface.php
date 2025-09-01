<?php

declare(strict_types = 1);

namespace App\Domain\Avarias\Repository;

use App\Domain\Avarias\Entity\Avarias;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AvariasRepositoryInterface
{
    // Métodos esperados para o repositório de Avarias

    public function listar(): array | Collection | LengthAwarePaginator;

    public function cadastrar(Avarias $avarias): Avarias;
w
    public function atualizar();

    public function excluir(): void;

    public function findById();
}
