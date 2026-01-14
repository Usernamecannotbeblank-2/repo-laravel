
@extends('layouts.main')

@section('content')
    <div class="container">
        <h2 class="pt-5">Katalog</h2>
        <div class="d-flex flex-row flex-wrap gap-5">
            @foreach ($parkets as $parket)
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $parket->vrsta_drveta }}</h5>
                        <p class="card-text">
                            <strong>Klasa:</strong> {{ $parket->klasa_parketa }}<br>
                            <strong>Boja:</strong> {{ $parket->boja }}<br>
                            <strong>Vrsta:</strong> {{ $parket->vrsta }}<br>
                            <strong>Cena:</strong> {{ $parket->cena_po_m2 }} din/m²
                        </p>
                        <a href="{{ route('parkets.show', $parket->id) }}" class="btn btn-primary">Vise</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

{{-- <ul>
        @foreach ($parkets as $parket)
                <li>{{ $parket->naziv }}</li>
        @endforeach
    </ul>
     --}}