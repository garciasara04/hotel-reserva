<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;




class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return view('login');
   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // VALIDAR CAMPOS VACÍOS
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'El correo es obligatorio',
            'email.email' => 'El correo no es válido',
            'password.required' => 'La contraseña es obligatoria',
        ]);

        // BUSCAR USUARIO
        $user = \App\Models\User::where('email', $request->email)->first();

        // ❌ CORREO NO EXISTE
        if (!$user) {
            return back()->withErrors([
                'email' => 'Tu correo no está registrado'
            ])->withInput();
        }

        // ❌ CONTRASEÑA INCORRECTA
        if (!\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'La contraseña es incorrecta'
            ])->withInput();
        }

        // ✅ LOGIN CORRECTO
        \Illuminate\Support\Facades\Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('home');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}