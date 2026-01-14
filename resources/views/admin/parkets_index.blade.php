@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <h2>Upravljanje parketima</h2>
    <a href="{{ route('admin_parkets_create') }}" class="btn btn-primary mb-3">Kreiraj parket</a>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Vrsta drveta</th>
                <th>Klasa</th>
                <th>Boja</th>
                <th>Vrsta</th>
                <th>Cena</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            @foreach($parkets as $parket)
            <tr>
                <td>{{ $parket->id }}</td>
                <td>{{ $parket->vrsta_drveta }}</td>
                <td>{{ $parket->klasa_parketa }}</td>
                <td>{{ $parket->boja }}</td>
                <td>{{ $parket->vrsta }}</td>
                <td>{{ number_format($parket->cena_po_m2, 2) }}</td>
                <td>
                    <a href="{{ route('admin_parkets_edit', $parket->id) }}" class="btn btn-sm btn-warning">Uredi</a>
                    <form method="POST" action="{{ route('admin_parkets_destroy', $parket->id) }}" style="display:inline;">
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
