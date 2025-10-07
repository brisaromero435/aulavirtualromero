<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;   // 👈 IMPORTANTE
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // 👉 Mostrar formulario de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 👉 Mostrar formulario de registro
    public function showRegister()
    {
        return view('auth.register');
    }

    // 👉 Registro de usuario
    public function register(Request $request)
    {
        $request->validate([
            'username' => ['required','string','max:50','unique:users'],
            'email' => ['required','email','unique:users','ends_with:@gmail.com'],
            'password' => ['required','string','min:6','confirmed'],
            'role' => ['required','in:profesor,administrador'],
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Auth::login($user);

        return $user->role === 'administrador'
            ? redirect()->route('admin.index')->with('success','Registro exitoso')
            : redirect()->route('profesor.index')->with('success','Registro exitoso');
    }

    // 👉 Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = auth()->user()->role;

            return $role === 'administrador'
                ? redirect()->route('admin.index')
                : redirect()->route('profesor.index');
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas'
        ])->onlyInput('email');
    }

    // 👉 Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

