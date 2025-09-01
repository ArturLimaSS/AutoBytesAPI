<?php

declare(strict_types = 1);

namespace App\Domain\Orcamento\UseCase;

use App\Domain\Avarias\Entity\Avarias;
use App\Domain\Avarias\Repository\AvariasRepository;
use App\Domain\Orcamento\Entity\Orcamento;
use App\Domain\Orcamento\Repository\OrcamentoRepository;

use App\Domain\Servico\Entity\Servico;
use App\Domain\Servico\Repository\ServicoRepository;

class CadastrarOrcamentoUseCase implements CadastrarOrcamentoUseCaseInterface
{
    public function __construct(
        protected AvariasRepository $avariasRepository,
        protected ServicoRepository $servicoRepository,
        protected OrcamentoRepository $orcamentoRepository
    ) {
    }

    public function execute(array $dados): Orcamento
    {
        $orcamento = $this->orcamentoRepository->cadastrar(new Orcamento($dados));

        foreach ($dados["avarias"] as $avaria) {
            $avaria = new Avarias($avaria);
            $this->avariasRepository->cadastrar($avaria);
        }

        foreach ($dados["servicos"] as $servico) {
            $servico = new Servico($servico);
            $this->servicoRepository->cadastrar($servico);
        }

        return $orcamento;
    }
}
