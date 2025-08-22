
@extends('layouts.dashboard')

@section('content')
    <section>
        <h2> Historique de connexion </h2>
    
        $usersHistories
        @if ($usersHistories->isEmpty())
            <p> Pas d Historique </p>
        @else
            <table border="1">
                <thead>
                    <tr>
                        <td> Name </td>
                        <td>Email</td>
                        <td> Last Login</td>
                        <td>Moment</td>
                    </tr>
                </thead>
    
                <tbody>
                    @foreach ($usersHistories as $history )
                        @if (! empty($history->user))
                            <tr>
                                <td>{{ $history->user->name }}</td>
                                <td>{{ $history->user->email }}</td>
                                <td>{{ $history->user->created_at }}</td>
                                <td>{{ $history->user->created_at->diffForHumans() }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
    
            {{ $usersHistories->links() }}
        @endif
    </section>
@endsection