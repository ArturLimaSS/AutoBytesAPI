<?php

namespace App\Domain\Avarias\Routes;



use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
Route::group(['prefix' => 'avarias'], function () {
// Add your Avarias routes here
});
});
