@extends('layouts.main')

@section('content')
    <div class="container">
        <h2 class="pt-5">Katalog</h2>
        <div class="d-flex flex-row flex-wrap gap-5">
            @foreach ($zalihas as $zaliha)
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        PLACEHOLDER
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