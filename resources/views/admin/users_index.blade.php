@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <h2>Upravljanje korisnicima</h2>
    <a href="{{ route('admin_users_create') }}" class="btn btn-primary mb-3">Kreiraj korisnika</a>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ime</th>
                <th>Email</th>
                <th>Uloga</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->ime_prezime }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <a href="{{ route('admin_users_edit', $user->id) }}" class="btn btn-sm btn-warning">Uredi</a>
                    <form method="POST" action="{{ route('admin_users_destroy', $user->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Briši</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
