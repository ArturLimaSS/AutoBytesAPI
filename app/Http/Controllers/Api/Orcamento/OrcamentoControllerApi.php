<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Api\Orcamento;

use App\Domain\Orcamento\UseCase\AtualizarOrcamentoUseCaseInterface;
use App\Domain\Orcamento\UseCase\CadastrarOrcamentoUseCaseInterface;
use App\Domain\Orcamento\UseCase\ExcluirOrcamentoUseCaseInterface;
use App\Domain\Orcamento\UseCase\ListarOrcamentoUseCaseInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrcamentoControllerApi extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->useCase(ListarOrcamentoUseCaseInterface::class, $request->all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return $this->useCase(CadastrarOrcamentoUseCaseInterface::class, $request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return $this->useCase(AtualizarOrcamentoUseCaseInterface::class, $request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        return $this->useCase(interfaceName: ExcluirOrcamentoUseCaseInterface::class, dados: $request->all());
    }
}
