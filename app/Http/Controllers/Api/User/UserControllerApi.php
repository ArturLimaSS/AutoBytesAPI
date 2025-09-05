<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Api\User;

use App\Domain\User\UseCase\LoginUseCaseInterface;
use App\Handler\ResponseHandler;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserControllerApi extends Controller
{
    public function __construct(
        protected LoginUseCaseInterface $loginUseCase
    ) {
    }

    public function login(Request $request)
    {
        try {
            $retorno = $this->loginUseCase->execute($request->all());

            return ResponseHandler::success("Login efetuado com sucesso", $retorno);
        } catch (\Throwable $th) {
            return ResponseHandler::error($th->getMessage(), $th, 500);
        }
    }
}
