@extends('layouts.app') 

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold"> Mes requetes </h1>
    <a href="{{ route('requests.create') }}" class=" bg-blue-600 text-white px-4 py-2 rounded hover mb-4">
        + Nouvelle requetes 
    </a>
    
</div>
@if (session('success'))
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif
<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <table class="w-full border-collapse">
        <thead class="bg-gray-200 text-gray-700">
            <tr>
                <th class="py-3 px-4 text-left"> Type de requete </th>
                <th class="py-3 px-4 text-left"> Date de soumission </th>
                <th class="py-3 px-4 text-left"> Status </th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $req )
              <tr class="border-b">
                <td class="py-2 px-4"> {{ $req-> Type }}</td>
                <td class="py-2 px-4"> {{ $req->created_at->format('d/m/Y H:i') }}</td>
                <td class="py-2 px-4">
                    @if ($re->status == 'en cours')
                     <span class="bg-yellow-100 text-yellow-700 px-2 py-1"> En cours</span>
                    @elseif ($req->status == 'traité')
                     <span class="bg-green-100 text-green-700 px-2 py-1 rounded">Traité</span>
                    @else
                     <span class="bg-red-100 text-red-700 px-2 py-1 rounded"> Rejeté </span>
                    @endif
                </td>
              </tr>  
         @empty
            <tr>
                <td colspan="3" class="text-center px-4 text-gray-500"> Aucune requete trouvee </td>
            </tr>
            @endforelse
        </tbody>   
    </table>
</div>
@endsection