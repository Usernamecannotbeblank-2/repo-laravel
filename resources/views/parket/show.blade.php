@extends('layouts.main')


@section('title')
{{ $parket->vrsta }}
@endsection

@section('content')
<div class="container">
    <h2 class="pt-5">{{ $parket->vrsta }}</h2>
    {{ $parket->cena_po_m2 }}



    {{ $parket->vrsta_drveta }}
    {{ $parket->klasa_parketa }}
    {{ $parket->boja }}

    <a class="btn btn-primary" href="{{ route('porudzbinas.createe', ['id' => $parket->id]) }}">Prouci</a>
    
</div>

@endsection

