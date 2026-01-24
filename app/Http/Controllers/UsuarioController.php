<?php

namespace App\Http\Controllers;
use App\Models\Usuario;
use Illuminate\Http\Request;
use App\Http\Requests\UsuarioRequest;
use DB;
use function Laravel\Prompts\select;
use function Laravel\Prompts\table;


class UsuarioController extends Controller
{
//Logica de Negocio php
    public function index(Request $request)
    {
        // $usuarios = \App\Models\Usuario::all();
        // return view('usuarios', compact('usuarios'));

        // $usuarios = DB::table('usuarios')->get();
        // return view('usuarios', compact('usuarios'));

        $query = $request->get('buscar');
        //Buscar en la bd usando when para aplicar en el query si hay texto
        $usuarios = \App\Models\Usuario::when($query, function ($q) use ($query) {
            return $q->where('nombre', 'LIKE', "%{$query}%")
                    ->orWhere('apellidos', 'LIKE', "%{$query}%")
                    ->orWhere('correo', 'LIKE', "%{$query}%")
                    ->orWhere('edad','LIKE',"%{$query}%")
                    ->orWhere('id','LIKE',"%{$query}%");
        })->get();
        return view('usuarios', compact('usuarios', 'query'));
    }

    public function create()
    {
        //
        
    }

    public function store(UsuarioRequest $request)
{
    // 1. Configuración del reCAPTCHA
    $secret = "6LcyDFAsAAAAAFmcBnSY2ZEpxfns_B3l502RZMpP";
    $response = $request->input('g-recaptcha-response');
    $remoteip = $_SERVER['REMOTE_ADDR'];

    // Usamos cURL en lugar de file_get_contents para mayor estabilidad
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'secret'   => $secret,
        'response' => $response,
        'remoteip' => $remoteip
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $json = curl_exec($ch);
    curl_close($ch);
    
    $captchaSuccess = json_decode($json);

    // 2. Validación de la respuesta
    // Verificamos si la respuesta es nula o si success es false
    if (!$captchaSuccess || !$captchaSuccess->success) {
        return back()
            ->withErrors(['nombre' => 'Validación de seguridad fallida. Por favor, marca la casilla del captcha.'])
            ->withInput();
    }

    // 3. Si todo está bien, guardamos
    \App\Models\Usuario::create($request->validated());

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
