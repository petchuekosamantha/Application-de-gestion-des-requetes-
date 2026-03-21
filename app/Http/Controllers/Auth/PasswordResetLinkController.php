<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\CustomResetPassword;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class PasswordResetLinkController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }
    public function store(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();
        if ($user) {
            Notification::route('mail', $user->email)->notify((new CustomResetPassword($user))->delay(now()->addMinutes(5)));
        }
        return back()->with('status', 'Un email de reinitialisation sera envoyé dans 5 minutes si cet email est enregistre.');
    }
    
     
}
