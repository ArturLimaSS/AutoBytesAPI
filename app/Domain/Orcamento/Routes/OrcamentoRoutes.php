<?php

namespace App\Domain\Orcamento\Routes;



use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
Route::group(['prefix' => 'orcamento'], function () {
// Add your Orcamento routes here
});
});
