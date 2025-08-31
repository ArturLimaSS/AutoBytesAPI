<?php

declare(strict_types = 1);

namespace App\Domain\User\UseCase;

use App\Models\User as UserModel;

interface LoginUseCaseInterface
{
    public function execute(array $dados): UserModel;
}
