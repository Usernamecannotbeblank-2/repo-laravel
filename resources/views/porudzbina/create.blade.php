<form method="POST" action="{{ route('porudzbinas.store') }}">
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <input type="hidden" name="parket_id" value="{{ $parket->id }}">

    <label for="adresa_isporuke">Unesite adresu:</label>
    <input type="text" name="adresa_isporuke">

    <label for="porucena_kolicina">Unesite kolicinu u metrima:</label>
    <input type="number" name="porucena_kolicina" step="0.01">

    <button type="submit">Poruci</button>



</form>