<?php

namespace App\Http\Controllers;


use App\Models\Message;
use App\Models\Request as ModelsRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function show(Request $request){
        $messages = $request->messages()->with('user')->orderBy('create_at')->get();
        return view('chat.show', compact('request', 'messages'));
    }
    public function send(Request $request, Request $request){
        $request->validate([
            'content'=> 'required|string',
        ]);
        Message::created([
            'request_id'=> $request->id,
            'user_id'=> Auth::id(),
            'content'=>$request->content,
        ]);
        return back();
    }
    public function index()
    {
        return view('chat.show');
    }

}
