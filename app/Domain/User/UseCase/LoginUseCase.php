<?php

declare(strict_types = 1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Repository\UserRepository;
use App\Models\User as UserModel;
use Exception;
use Illuminate\Support\Facades\Hash;

class LoginUseCase implements LoginUseCaseInterface
{
    public function __construct(
        protected UserRepository $userRepository
    ) {
    }

    public function execute(array $dados): UserModel
    {
        if (! auth()->attempt($dados)) {
            throw new Exception("Credenciais invalidas ou conta nao existente", 401);
        }

        $user = auth()->user();

        if (! isset($user)) {
            throw new Exception("Credenciais invalidas ou conta nao existente", 401);
        }

        if (! $user || ! Hash::check($dados["password"], $user->password)) {
            throw new Exception("Credenciais invalidas ou conta nao existente", 401);
        }

        return $user;
    }
}
