<?php

declare(strict_types = 1);

namespace App\Domain\Servico\Repository;

use App\Domain\Servico\Entity\Servico;
use App\Models\ServicoModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ServicoRepositoryInterface
{
    // Métodos esperados para o repositório de Servico

    public function listar(array $dados): array | Collection | LengthAwarePaginator;

    public function cadastrar(Servico $servico): Servico;

    public function atualizar(Servico $servico): Servico;

    public function excluir(Servico $servico): void;

    public function findById($servico_id): ServicoModel | Collection;
}
