@extends('layouts.main')

@section('content')
    <div class="container">
        <h2 class="pt-5">Lista Zaliha</h2>
        <div class="d-flex flex-row flex-wrap gap-5">
            @foreach ($zalihas as $zaliha)
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $zaliha->parket->vrsta_drveta }}</h5>
                        <p class="card-text">
                            <strong>Klasa:</strong> {{ $zaliha->parket->klasa_parketa }}<br>
                            <strong>Boja:</strong> {{ $zaliha->parket->boja }}<br>
                            <strong>Vrsta:</strong> {{ $zaliha->parket->vrsta }}<br>
                            <strong>Cena:</strong> {{ $zaliha->parket->cena_po_m2 }} din/m²<br>
                            <strong>Dostupna količina:</strong> {{ $zaliha->kolicina }} m²
                        </p>
                        <form method="POST" action="{{ route('zalihas.update', $zaliha->id) }}">
                            @csrf
                            @method('PATCH')

                            <label for="kolicina">Ažuriraj stanje zalihe:</label>
                            <input type="number" name="kolicina" step="0.01">

                            <button type="submit" class="btn btn-primary">Ažuriraj</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection