<?php

declare(strict_types = 1);

namespace App\Domain\Orcamento\Routes;

use App\Http\Controllers\Api\Orcamento\OrcamentoControllerApi;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::resource("orcamento", OrcamentoControllerApi::class);
});
