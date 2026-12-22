<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home', [
        'institucion' => 'Escuela de Posgrado - UNA Puno',
    ]);
})->name('home');
