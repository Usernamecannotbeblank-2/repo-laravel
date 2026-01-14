@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <h2>Pregled porudzbina</h2>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Parket</th>
                <th>Kupac</th>
                <th>Vozač</th>
                <th>Status</th>
                <th>Količina</th>
            </tr>
        </thead>
        <tbody>
            @foreach($porudzbinas as $porudzbina)
            <tr>
                <td>{{ $porudzbina->id }}</td>
                <td>{{ $porudzbina->zaliha->parket->vrsta_drveta ?? 'N/A' }}</td>
                <td>{{ $porudzbina->kupac->ime_prezime ?? 'N/A' }}</td>
                <td>{{ $porudzbina->vozac->ime_prezime ?? 'N/A' }}</td>
                <td>{{ $porudzbina->status }}</td>
                <td>{{ number_format($porudzbina->porucena_kolicina, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
