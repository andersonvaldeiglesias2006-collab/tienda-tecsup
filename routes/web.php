<?php

use App\Http\Controllers\StoreController;
use App\Http\Controllers\PokedexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'index']);
Route::get('/checkout/{product}',  [StoreController::class, 'checkout']);
Route::post('/checkout/{product}', [StoreController::class, 'processCheckout']);

Route::get('/pokedex',         [PokedexController::class, 'index']);
Route::get('/pokedex/buscar',  [PokedexController::class, 'buscar']);