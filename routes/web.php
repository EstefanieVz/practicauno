<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('formularios.formulario');
});

Route::get('/guardar',[UsuarioController::class,'store'])->name('guardar');

Route::get('/mostrar', [UsuarioController::class,'index'])->name('mostrar');
