<?php

namespace App\Domain\Oficina\Aggregated\OficinaUser\Repository;

use App\Models\OficinaUserModel;

class OficinaUserRepository
{
  public function __construct(
    protected OficinaUserModel $model
  ) {
  }

  public function findByOficinaId(int $oficina_id)
  {
    return $this->model->where("oficina_id", "=", $oficina_id)->first();
  }
  public function findByUserId(int $user_id)
  {
    return $this->model->where("user_id", "=", $user_id)->first();
  }
}