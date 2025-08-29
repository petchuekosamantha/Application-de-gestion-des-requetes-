<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function register (Request $request){
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed:password_again',
        ]);

        $request->session()->regenerate();

        $user = User::create($validatedData);
        Auth::login($user);

        return redirect()->route('dashboard');
    }
    public function showloginForm()
    {
        return view('blog.login');
    }

    public function destroy()
    {
        Auth::logout();
        return redirect('blog.login');
    }
}

