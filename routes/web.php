<?php

use App\Models\Character;
use Illuminate\Support\Facades\Route;

// Ruta principal: Ver héroes con su universo
Route::get('/', function () {
    return Character::with('universe')->get();
});

// Ruta para probar que puedes crear uno nuevo
Route::get('/crear', function () {
    Character::create([
        'name' => 'Iron Man',
        'real_name' => 'Tony Stark',
        'gender' => 'Male',
        'id_universe' => 1 
    ]);
    return "Héroe creado exitosamente";
});