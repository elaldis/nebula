<?php

use Illuminate\Support\Facades\Route;

// Ruta para la página de Inicio (http://localhost/nebula/public/)
Route::get('/', function () {
    return view('index'); // Llama a index.blade.php
});

// Ruta para la Bolsa / Carrito (http://localhost/nebula/public/carrito)
Route::get('/carrito', function () {
    return view('carrito'); // Llama a carrito.blade.php
});