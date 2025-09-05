<?php

declare(strict_types = 1);

namespace App\Domain\Oficina\Routes;

use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::group(['prefix' => 'oficina'], function () {
        // Add your Oficina routes here
    });
});
