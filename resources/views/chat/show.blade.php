@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto p-4">
    <h2 class="text-xl font-bold mb-4"> Chat - Requete : {{ $request->description }}</h2>
    <div class="bg-white shadow rounded p-4 h-96 overflow-y-auto mb-4">
        @foreach ( $request->messages as $msg)
           <div class="mb-3">
              <div class="text-sm text-gray-600">
                {{ $msg->user->name}}
              </div>
              <div class="inline-block px-4 py-2 rounded bg-gray-200">
                {{ $msg->message}}
              </div>
           </div>
        @endforeach
    </div>
    <form method="POST" action="{{' chat.send'}}">
    @csrf
    <input type="hidden" name="request_id" value="{{ $request->id}}">
    <div class="flex space-x-2">
        <input type="text" name="message" class="flex-1 border rounded px-3 py-2" placeholder="Ecrire un message"required>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Envoyer
        </button>
    </div>
    </form>
</div>
@endsection