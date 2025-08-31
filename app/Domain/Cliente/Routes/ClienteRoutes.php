<?php

namespace App\Domain\Cliente\Routes;



use App\Http\Controllers\Api\Cliente\ClienteControllerApi;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
  Route::group(['prefix' => 'cliente'], function () {
    Route::post("/cadastrar", [ClienteControllerApi::class, "cadastrar"]);
  });
});
