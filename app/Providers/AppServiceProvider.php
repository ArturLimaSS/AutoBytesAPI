<?php

declare(strict_types = 1);

namespace App\Providers;

use App\Domain\Avarias\UseCase\AtualizarAvariasUseCase;
use App\Domain\Avarias\UseCase\AtualizarAvariasUseCaseInterface;
use App\Domain\Avarias\UseCase\CadastrarAvariasUseCase;
use App\Domain\Avarias\UseCase\CadastrarAvariasUseCaseInterface;
use App\Domain\Avarias\UseCase\ExcluirAvariasUseCase;
use App\Domain\Avarias\UseCase\ExcluirAvariasUseCaseInterface;
use App\Domain\Avarias\UseCase\ListarAvariasUseCase;
use App\Domain\Avarias\UseCase\ListarAvariasUseCaseInterface;
use App\Domain\Cliente\UseCase\AtualizarClienteUseCase;
use App\Domain\Cliente\UseCase\AtualizarClienteUseCaseInterface;
use App\Domain\Cliente\UseCase\CadastrarClienteUseCase;
use App\Domain\Cliente\UseCase\CadastrarClienteUseCaseInterface;
use App\Domain\Cliente\UseCase\ExcluirClienteUseCase;
use App\Domain\Cliente\UseCase\ExcluirClienteUseCaseInterface;
use App\Domain\Cliente\UseCase\ListarClienteUseCase;
use App\Domain\Cliente\UseCase\ListarClienteUseCaseInterface;
use App\Domain\Oficina\UseCase\VerificaSeOficinaDoUsuarioFoiCadastradaUseCase;
use App\Domain\Oficina\UseCase\VerificaSeOficinaDoUsuarioFoiCadastradaUseCaseInterface;
use App\Domain\Servico\UseCase\AtualizarServicoUseCase;
use App\Domain\Servico\UseCase\AtualizarServicoUseCaseInterface;
use App\Domain\Servico\UseCase\CadastrarServicoUseCase;
use App\Domain\Servico\UseCase\CadastrarServicoUseCaseInterface;
use App\Domain\Servico\UseCase\ExcluirServicoUseCase;
use App\Domain\Servico\UseCase\ExcluirServicoUseCaseInterface;
use App\Domain\Servico\UseCase\ListarServicoUseCase;
use App\Domain\Servico\UseCase\ListarServicoUseCaseInterface;
use App\Domain\User\UseCase\LoginUseCase;
use App\Domain\User\UseCase\LoginUseCaseInterface;
use App\Domain\Veiculo\UseCase\AtualizarVeiculoUseCase;
use App\Domain\Veiculo\UseCase\AtualizarVeiculoUseCaseInterface;
use App\Domain\Veiculo\UseCase\CadastrarVeiculoUseCase;
use App\Domain\Veiculo\UseCase\CadastrarVeiculoUseCaseInterface;
use App\Domain\Veiculo\UseCase\ExcluirVeiculoUseCase;
use App\Domain\Veiculo\UseCase\ExcluirVeiculoUseCaseInterface;
use App\Domain\Veiculo\UseCase\ListarVeiculoUseCase;
use App\Domain\Veiculo\UseCase\ListarVeiculoUseCaseInterface;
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
            ListarClienteUseCaseInterface::class    => ListarClienteUseCase::class,
            AtualizarClienteUseCaseInterface::class => AtualizarClienteUseCase::class,
            ExcluirClienteUseCaseInterface::class   => ExcluirClienteUseCase::class,

            //Veiculo
            CadastrarVeiculoUseCaseInterface::class => CadastrarVeiculoUseCase::class,
            ListarVeiculoUseCaseInterface::class    => ListarVeiculoUseCase::class,
            AtualizarVeiculoUseCaseInterface::class => AtualizarVeiculoUseCase::class,
            ExcluirVeiculoUseCaseInterface::class   => ExcluirVeiculoUseCase::class,

            // Avarias
            CadastrarAvariasUseCaseInterface::class => CadastrarAvariasUseCase::class,
            ListarAvariasUseCaseInterface::class    => ListarAvariasUseCase::class,
            AtualizarAvariasUseCaseInterface::class => AtualizarAvariasUseCase::class,
            ExcluirAvariasUseCaseInterface::class   => ExcluirAvariasUseCase::class,

            // Serviços
            CadastrarServicoUseCaseInterface::class => CadastrarServicoUseCase::class,
            ListarServicoUseCaseInterface::class    => ListarServicoUseCase::class,
            AtualizarServicoUseCaseInterface::class => AtualizarServicoUseCase::class,
            ExcluirServicoUseCaseInterface::class   => ExcluirServicoUseCase::class,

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
