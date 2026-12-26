<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// CRUD API REST USER
route::get("/user",[UserController::class, "index"]);
route::post("/user",[UserController::class, "create"]);
route::get("/user/{id}",[UserController::class, "show"]);
route::put("/user/{id}",[UserController::class, "update"]);
route::delete("/user/{id}",[UserController::class, "delete"]);
