<?php

declare(strict_types = 1);

namespace App\Domain\Veiculo\Routes;

use App\Http\Controllers\Api\Veiculo\VeiculoControllerApi;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::resource("veiculo", VeiculoControllerApi::class);
});
