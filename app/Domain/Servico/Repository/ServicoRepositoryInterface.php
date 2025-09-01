<?php

declare(strict_types = 1);

namespace App\Domain\Servico\Repository;

use App\Domain\Servico\Entity\Servico;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ServicoRepositoryInterface
{
    // Métodos esperados para o repositório de Servico

    public function listar(): array | Collection | LengthAwarePaginator;

    public function cadastrar(Servico $servico): Servico;

    public function atualizar();

    public function excluir(): void;

    public function findById();
}
