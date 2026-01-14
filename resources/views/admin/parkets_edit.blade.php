@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <h2>Uredi parket</h2>
    
    <form method="POST" action="{{ route('admin_parkets_update', $parket->id) }}">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label class="form-label">Vrsta drveta</label>
            <input type="text" name="vrsta_drveta" class="form-control @error('vrsta_drveta') is-invalid @enderror" value="{{ old('vrsta_drveta', $parket->vrsta_drveta) }}">
            @error('vrsta_drveta')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Klasa parketa</label>
            <select name="klasa_parketa" class="form-control @error('klasa_parketa') is-invalid @enderror">
                <option value="">Odaberi</option>
                <option value="A" {{ old('klasa_parketa', $parket->klasa_parketa) === 'A' ? 'selected' : '' }}>A</option>
                <option value="B" {{ old('klasa_parketa', $parket->klasa_parketa) === 'B' ? 'selected' : '' }}>B</option>
                <option value="C" {{ old('klasa_parketa', $parket->klasa_parketa) === 'C' ? 'selected' : '' }}>C</option>
            </select>
            @error('klasa_parketa')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Boja</label>
            <input type="text" name="boja" class="form-control @error('boja') is-invalid @enderror" value="{{ old('boja', $parket->boja) }}">
            @error('boja')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Vrsta</label>
            <input type="text" name="vrsta" class="form-control @error('vrsta') is-invalid @enderror" value="{{ old('vrsta', $parket->vrsta) }}">
            @error('vrsta')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Cena po m²</label>
            <input type="number" step="0.01" name="cena_po_m2" class="form-control @error('cena_po_m2') is-invalid @enderror" value="{{ old('cena_po_m2', $parket->cena_po_m2) }}">
            @error('cena_po_m2')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <button type="submit" class="btn btn-success">Sačuvaj</button>
        <a href="{{ route('admin_parkets') }}" class="btn btn-secondary">Nazad</a>
    </form>
</div>
@endsection
