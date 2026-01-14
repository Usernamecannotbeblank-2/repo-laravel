@extends('layouts.main')

@section('content')
    <div class="container">
        <h2 class="pt-5">Porudzbine</h2>
        <div class="d-flex flex-row flex-wrap gap-5">
            @foreach ($porudzbinas as $porudzbina)
                <div class="card" style="width: 18rem;">
                <img src="..." class="card-img-top" alt="...">  {{-- AKO BUDE BILO VREMENA DODAJ SLIKE --}}
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                        <a href="{{ route('porudzbinas.show', $porudzbina->id) }}" class="btn btn-primary">Vise</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection