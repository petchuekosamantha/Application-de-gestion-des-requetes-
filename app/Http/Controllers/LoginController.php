<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function store(): RedirectResponse{
        $attributes = request()->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        return redirect()->route('dashboard');

        // if (Auth::attempt($attributes)) {
        //     // Succès : On régénère la session pour éviter les fixations de session
        //     request()->session()->regenerate();

        //     $user = Auth::user();

        //     // 2. Vérification du rôle
        //     if ($user->roles === 'ADMIN' || $user->roles === 'SUPER_ADMIN') {
        //         // dd('bienvenue');
        //         return redirect()->route('admin.dashboard');
        //     } else {
        //         // Si l'utilisateur est connecté mais n'est pas ADMIN
        //     return redirect()->route('user.dashboard'); // Ou une autre page pour les users lambda
        //     }
        // }
        
        // // dd('welcome');


        throw ValidationException::withMessages([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ]);
    }
    public function destroy()
    {
        Auth::logout();

        return redirect('homepage');
    }
}
