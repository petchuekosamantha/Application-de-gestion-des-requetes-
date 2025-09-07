@extends('layouts.app') 

@section('content')
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h1 class="text-xl font-bold mb-4"> Nouvelle requete</h1>
        <form action="{{ route('requests.store') }}" method="POST">
            @csrf
            @dump('errors');
            <div class="mb-3">
                <label class="block font-medium"> Type de requete </label>
                <input type="text" name="type" class="w-full border rounded px-3 py-2" required>
                
            </div>
            <button class="submit" class="w-full bg-blue-600 text-white py-2 rounded"> Enregistrer </button>
        </form>    
    </div>
</body>    

@endsection