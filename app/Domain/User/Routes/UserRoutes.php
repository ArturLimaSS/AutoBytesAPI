<?php

namespace App\Domain\User\Routes;

use App\Http\Controllers\Api\Auth\AuthControllerApi;
use App\Http\Controllers\Api\User\UserController;
use Illuminate\Support\Facades\Route;


Route::group(["prefix" => "auth"], function () {
  Route::post("/login", [AuthControllerApi::class, "login"]);
});

Route::middleware('auth:sanctum')->group(function () {
  Route::group(['prefix' => 'user'], function () {
    Route::get('/login', [UserController::class, "login"]);
  });
});
