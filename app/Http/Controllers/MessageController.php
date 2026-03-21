<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Request;
use Illuminate\Support\Facades\Auth;


class MessageController extends Controller
{
    public function show($request_id)
    {
        $request_id = Request::with('message.user')->findOrFail($request_id);
        return view('chat.show', compact('request'));
    }
    public function store(Request $req)
    {
       Message::create([
        'request_id' => $req->request_id,
        'user_id' => Auth::id(),
        'message' => $req->message
       ]);
       return back();
    }
}
