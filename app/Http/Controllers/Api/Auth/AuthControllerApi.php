<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Api\Auth;

use App\Domain\User\UseCase\LoginUseCaseInterface;
use App\Handler\ResponseHandler;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthControllerApi extends Controller
{
    public function __construct(
        protected LoginUseCaseInterface $loginUseCase
    ) {
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->only("email", "password");
            $user        = $this->loginUseCase->execute(dados: $credentials);

            $token = $user->createToken("authToken")->plainTextToken;

            return ResponseHandler::success("Login efetuado com sucesso", [
                "user"  => $user,
                "token" => $token,
            ]);
        } catch (\Throwable $th) {
            return ResponseHandler::error($th->getMessage(), $th, 500);
        }
    }
}
