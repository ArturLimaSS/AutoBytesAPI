<?php

namespace App\Domain\Servico\Routes;



use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
Route::group(['prefix' => 'servico'], function () {
// Add your Servico routes here
});
});
