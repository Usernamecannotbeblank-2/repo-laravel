@extends('layouts.main')

@section('content')
    <div class="container">
        <h2 class="pt-5">Moje porudzbine</h2>
        <div class="d-flex flex-row flex-wrap gap-5">
            @foreach ($porudzbinas as $porudzbina)
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $porudzbina->zaliha->parket->vrsta_drveta }}</h5>
                        <p class="card-text">
                            <strong>Klasa:</strong> {{ $porudzbina->zaliha->parket->klasa_parketa }}<br>
                            <strong>Boja:</strong> {{ $porudzbina->zaliha->parket->boja }}<br>
                            <strong>Vrsta:</strong> {{ $porudzbina->zaliha->parket->vrsta }}<br>
                            <strong>Cena:</strong> {{ $porudzbina->zaliha->parket->cena_po_m2 }} din/m²<br>
                            <strong>Naručena količina:</strong> {{ $porudzbina->porucena_kolicina }} m²<br>
                            <strong>Status:</strong> {{ $porudzbina->status }}
                        </p>
                        <a href="{{ route('porudzbinas.show', $porudzbina->id) }}" class="btn btn-primary">Vise</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection