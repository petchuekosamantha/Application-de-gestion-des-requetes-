<?php

namespace App\Http\Controllers;

use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;
class RequestController extends Controller
{
    public function index ()
    {
        $requests = Request::where('user_id', Auth::id())->latest()->get();
        return view('requests.index', compact('requests'));
    }
    public function create(){
        return view('requests.create');
    }
        public function store(HttpRequest $request){
            $request->validate([
                'type' => 'required|string|max:255',
            ]);
            Request::create ([
                'user_id' => Auth::id(),
                'type' => $request->type,
                'status' => 'en cours',
            ]);
            return redirect()->route('requests.index')->with('success', 'requete enregistree avec succes');
        }
}
