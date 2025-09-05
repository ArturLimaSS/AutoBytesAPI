<?php

declare(strict_types = 1);

namespace App\Domain\Cliente\Routes;

use App\Http\Controllers\Api\Cliente\ClienteControllerApi;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::resource("cliente", ClienteControllerApi::class);
});
