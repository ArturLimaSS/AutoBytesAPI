<?php

namespace App\Domain\Oficina\UseCase;

interface VerificaSeOficinaDoUsuarioFoiCadastradaUseCaseInterface
{
  public function execute(): bool;
}