<?php

declare(strict_types = 1);

namespace App\Domain\Orcamento\Repository;

use App\Domain\Orcamento\Entity\Orcamento;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface OrcamentoRepositoryInterface
{
    // Métodos esperados para o repositório de Orcamento

    public function listar(array $dados): array | Collection | LengthAwarePaginator;

    public function cadastrar(Orcamento $orcamento);

    public function atualizar();

    public function excluir(): void;

    public function findById();
}
