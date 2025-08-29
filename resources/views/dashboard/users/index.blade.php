@extends('layouts.dashboard') 

@section('content')
    <h1>Liste des utilisateurs</h1>
      @dump($errors)

    @if ( $users->isEmpty())
        <p>Aucun utilisateur n'est encore enregistré.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date d'inscription</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    @yield('content')
@endsection
