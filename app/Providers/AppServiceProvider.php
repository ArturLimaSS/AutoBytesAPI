<?php

declare(strict_types = 1);

namespace App\Providers;

use App\Domain\Cliente\UseCase\CadastrarClienteUseCase;
use App\Domain\Cliente\UseCase\CadastrarClienteUseCaseInterface;
use App\Domain\Oficina\UseCase\VerificaSeOficinaDoUsuarioFoiCadastradaUseCase;
use App\Domain\Oficina\UseCase\VerificaSeOficinaDoUsuarioFoiCadastradaUseCaseInterface;
use App\Domain\User\UseCase\LoginUseCase;
use App\Domain\User\UseCase\LoginUseCaseInterface;
use App\Domain\Veiculo\UseCase\CadastrarVeiculoUseCase;
use App\Domain\Veiculo\UseCase\CadastrarVeiculoUseCaseInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $bindings = [
            // Oficina
            VerificaSeOficinaDoUsuarioFoiCadastradaUseCaseInterface::class => VerificaSeOficinaDoUsuarioFoiCadastradaUseCase::class,

            // Usuario
            LoginUseCaseInterface::class => LoginUseCase::class,

            //cliente
            CadastrarClienteUseCaseInterface::class => CadastrarClienteUseCase::class,

            //Veiculo
            CadastrarVeiculoUseCaseInterface::class => CadastrarVeiculoUseCase::class,
        ];

        foreach ($bindings as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
