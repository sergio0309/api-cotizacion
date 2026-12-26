<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// CRUD API REST USER
route::get("/user",UserController::class);
route::post("/user",[UserController::class, "create"]);
route::get("/user/{id}",[UserController::class, "show"]);
route::put("/user/{id}",[UserController::class, "update"]);
route::delete("/user/{id}",[UserController::class, "delete"]);

//CRUD ROLES
Route::apiResource("role", RoleController::class);

//CRUD AUTENTICACION
Route::prefix('/v1/auth')->group(function () {
    Route::post("/login",[AuthController::class, "login"]);
    Route::post("/register",[AuthController::class, "register"]);
    Route::middleware('auth:sanctum')->group(function(){
        Route::get("/profile",[AuthController::class, "profile"]);
        Route::post("/logout",[AuthController::class, "logout"]);
    });
});


