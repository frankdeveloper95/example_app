<?php

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Category
Route::prefix('category')->group(function () {
    Route::get("/get", [CategoriaController::class, "index"]);
    Route::get("/{id}", [CategoriaController::class, "show"]);
    Route::post("/save", [CategoriaController::class, "store"]);
    Route::put("/update/{id}", [CategoriaController::class, "update"]);
    Route::delete("/delete/{id}", [CategoriaController::class, "destroy"]);
});

//Product
Route::prefix('product')->group(function () {
    Route::get("/get", [ProductoController::class, "index"]);
    Route::get("/{id}", [ProductoController::class, "show"]);
    Route::post("/save", [ProductoController::class, "store"]);
    Route::put("/update/{id}", [ProductoController::class, "update"]);
    Route::delete("/delete/{id}", [ProductoController::class, "destroy"]);
});
