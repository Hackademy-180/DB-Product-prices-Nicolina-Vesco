<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, "home"])->name("home");
Route::get("/prices", [PublicController::class, "prices"])->name("prices");
Route::get("/prices/create-prices", [PublicController::class, "create_prices"])->name("create_prices");
Route::post("/price/add", [PublicController::class, "add_price"])->name("add_price");


