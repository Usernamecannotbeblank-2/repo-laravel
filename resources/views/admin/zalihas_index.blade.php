@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <h2>Pregled zaliha</h2>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Parket</th>
                <th>Količina (m²)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($zalihas as $zaliha)
            <tr>
                <td>{{ $zaliha->id }}</td>
                <td>{{ $zaliha->parket->vrsta_drveta ?? 'N/A' }}</td>
                <td>{{ number_format($zaliha->kolicina, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
