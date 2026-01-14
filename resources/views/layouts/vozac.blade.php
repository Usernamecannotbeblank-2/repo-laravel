@extends('layouts.main')

@section('content')
<div class="container">
    <h2 class="pt-5">@yield('page_header')</h2>

    <div class="d-flex flex-row flex-wrap gap-5">
        @foreach ($porudzbinas as $porudzbina)
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">Porudzbina #{{ $porudzbina->id }}</h5>

                    <p class="card-text">
                        Adresa: {{ $porudzbina->adresa_isporuke }} <br>
                        Količina: {{ $porudzbina->porucena_kolicina }} m²
                    </p>

                    <form method="POST"
                          action="{{ route('porudzbine_vozac_update', $porudzbina->id) }}">
                        @csrf
                        @method('PATCH')

                        <label for="status">Status</label>
                        <select name="status">
                            <option @if ($porudzbina->status === 'kreirana')
                                selected
                            @endif value="kreirana">Nova</option>
                            <option @if ($porudzbina->status === 'u_transportu')
                                selected 
                            @endif value="u_transportu">Preuzeta</option>
                            <option @if ($porudzbina->status === 'isporucena')
                                selected
                            @endif value="isporucena">Isporučena</option>
                            <option @if ($porudzbina->status === 'neuspesna')
                                selected
                            @endif value="neuspesna">Neuspešna</option>
                        </select>

                        <button type="submit" class="btn btn-primary">
                            @yield('button')
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
