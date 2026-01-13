<?php

namespace App\Http\Controllers;
use App\Models\Usuario;
use Illuminate\Http\Request;
use App\Http\Requests\UsuarioRequest;


class UsuarioController extends Controller
{
//Logica de Negocio php
    public function index()
    {
        //$usuarios = Usuarios::all();
        $usuarios = \App\Models\Usuario::all();
        return view('usuarios', compact('usuarios'));
    }

    public function create()
    {
        //
        
    }

    public function store(UsuarioRequest $request)
    {
        //
        Usuario::create($request->validated());
        return redirect()->route('mostrar');
        }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
