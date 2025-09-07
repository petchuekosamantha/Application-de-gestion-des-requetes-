<?php

namespace App\Http\Controllers;

use App\Models\Request as ModelsRequest;
use App\Models\UserHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{     
    public function login(){
        return view('blog.login');
    }
    public function store(): RedirectResponse
    {
        $attributes = request()->validate([
            'email'=> ['required' , 'email'],
            'password'=> ['required']

        ]);

        if(! Auth::attempt($attributes))
        {
            throw ValidationException::withMessages([
                'email'=> 'sorry',
            ]);
        }

        request()->session()->regenerate();
         
        UserHistory::create([
            'user_id' => Auth::id()
        ]);


        return redirect()->route('dashboard');
    }

    public function destroy()
    {
        Auth::logout();
        return redirect('homepage');
    }
}


