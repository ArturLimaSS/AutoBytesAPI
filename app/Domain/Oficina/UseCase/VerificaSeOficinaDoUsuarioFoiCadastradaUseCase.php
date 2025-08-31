<?php

namespace App\Domain\Oficina\UseCase;

use App\Domain\Oficina\Aggregated\OficinaUser\Repository\OficinaUserRepository;

class VerificaSeOficinaDoUsuarioFoiCadastradaUseCase implements VerificaSeOficinaDoUsuarioFoiCadastradaUseCaseInterface
{

  public function __construct(
    protected OficinaUserRepository $oficinaUserRepository
  ) {
  }
  public function execute(): bool
  {
    $user_id = auth()->user()->id;
    $oficina_user = $this->oficinaUserRepository->findByUserId($user_id);

    return isset($oficina_user);
  }
}