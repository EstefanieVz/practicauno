<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('formularios.formulario');
})->name('index');



Route::get('/mostrar', [UsuarioController::class,'index'])->name('mostrar');

// Cambia Route::get por Route::post
// Route::get('/guardar',[UsuarioController::class,'store'])->name('guardar');
// En routes/web.php
Route::post('/guardar', [UsuarioController::class, 'store'])->name('guardar');