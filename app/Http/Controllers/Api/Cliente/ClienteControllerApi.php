<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Api\Cliente;

use App\Domain\Cliente\UseCase\AtualizarClienteUseCaseInterface;
use App\Domain\Cliente\UseCase\CadastrarClienteUseCaseInterface;
use App\Domain\Cliente\UseCase\ExcluirClienteUseCaseInterface;
use App\Domain\Cliente\UseCase\ListarClienteUseCaseInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClienteControllerApi extends Controller
{
    public function store(Request $request)
    {
        return $this->useCase(CadastrarClienteUseCaseInterface::class, $request->all());
    }

    public function index(Request $request)
    {
        return $this->useCase(ListarClienteUseCaseInterface::class, $request->all());
    }

    public function update(Request $request)
    {
        return $this->useCase(AtualizarClienteUseCaseInterface::class, $request->all());
    }

    public function destroy(Request $request)
    {
        return $this->useCase(ExcluirClienteUseCaseInterface::class, $request->all());
    }
}
