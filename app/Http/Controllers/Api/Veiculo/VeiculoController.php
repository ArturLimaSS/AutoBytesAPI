<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Api\Veiculo;

use App\Domain\Veiculo\UseCase\CadastrarVeiculoUseCaseInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VeiculoController extends Controller
{
    public function cadastrar(Request $request)
    {
        return $this->useCase(CadastrarVeiculoUseCaseInterface::class, $request->all());
    }
}
