<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\Routes;

use App\Http\Controllers\Api\Veiculo\VeiculoController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::group(['prefix' => 'veiculo'], function () {
        Route::post("/cadastrar", [VeiculoController::class, "cadastrar"]);
    });
});
