<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

     public function index()
     {
         $users = User::all();
         return view('users.index',compact('users'));
     }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users'
        ]);
        $password = Str::random(8);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'roles' => $request->roles,
            'password'=> Hash::make($request->$password),
        ]);
        
        return redirect()
            ->route('users.index')
            ->with('Utilisateur cree avec sucessss');
            
    }
    // public function create(): View{
    //     return view('users.create');
    // }
    public function list()
    {
        $users = User::all();
        return response()->json($users);
    }
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Utilisateur introuvable'],404);
        }
        $user->update($request->only(['name', 'email']));
        return back();
    }
}
