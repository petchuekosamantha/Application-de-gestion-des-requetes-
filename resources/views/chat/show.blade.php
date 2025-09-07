@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Discussion - Requête #{{ $requete->id }}</h2>

    <div class="bg-white shadow rounded p-4 h-96 overflow-y-scroll mb-4">
        @foreach($messages as $message)
            <div class="mb-2">
                <span class="font-semibold {{ $message->user_id == Auth::id() ? 'text-blue-600' : 'text-gray-700' }}">
                    {{ $message->user->name }} :
                </span>
                <span>{{ $message->content }}</span>
                <span class="text-xs text-gray-400">({{ $message->created_at->diffForHumans() }})</span>
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('chat_send', $requete->id) }}" class="flex">
        @csrf
        <input type="text" name="content" placeholder="Écrire un message..."
               class="flex-1 border rounded-l px-3 py-2 focus:outline-none" required>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-r">Envoyer</button>
    </form>
</div>
@endsection