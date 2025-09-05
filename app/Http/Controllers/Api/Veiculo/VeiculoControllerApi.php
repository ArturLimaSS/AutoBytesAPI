<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Api\Veiculo;

use App\Domain\Veiculo\UseCase\AtualizarVeiculoUseCaseInterface;
use App\Domain\Veiculo\UseCase\CadastrarVeiculoUseCaseInterface;
use App\Domain\Veiculo\UseCase\ExcluirVeiculoUseCaseInterface;
use App\Domain\Veiculo\UseCase\ListarVeiculoUseCaseInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VeiculoControllerApi extends Controller
{
    public function store(Request $request)
    {
        return $this->useCase(CadastrarVeiculoUseCaseInterface::class, $request->all());
    }

    public function index(Request $request)
    {
        return $this->useCase(ListarVeiculoUseCaseInterface::class, $request->all());
    }

    public function update(Request $request)
    {
        return $this->useCase(AtualizarVeiculoUseCaseInterface::class, $request->all());
    }

    public function destroy(Request $request)
    {
        return $this->useCase(ExcluirVeiculoUseCaseInterface::class, $request->all());
    }
}
