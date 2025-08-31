<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Api\Cliente;

use App\Domain\Cliente\UseCase\CadastrarClienteUseCaseInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClienteControllerApi extends Controller
{
    public function cadastrar(Request $request)
    {
        return $this->useCase(CadastrarClienteUseCaseInterface::class, $request->all());
    }
}
