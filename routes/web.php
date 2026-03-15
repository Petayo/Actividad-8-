<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UniverseController;
use App\Http\Controllers\SuperheroController;

Route::get('/', function () {
    return redirect('/universes');
});

Route::resource('universes', UniverseController::class);
Route::resource('superheroes', SuperheroController::class);