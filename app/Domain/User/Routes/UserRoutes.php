<?php

declare(strict_types = 1);

namespace App\Domain\User\Routes;

use App\Http\Controllers\Api\Auth\AuthControllerApi;
use App\Http\Controllers\Api\User\UserControllerApi;
use Illuminate\Support\Facades\Route;

Route::group(["prefix" => "auth"], function () {
    Route::post("/login", [AuthControllerApi::class, "login"]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::group(['prefix' => 'user'], function () {
        Route::get('/login', [UserControllerApi::class, "login"]);
    });
});
