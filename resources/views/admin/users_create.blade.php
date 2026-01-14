@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <h2>Kreiraj korisnika</h2>
    
    <form method="POST" action="{{ route('admin_users_store') }}">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Ime i prezime</label>
            <input type="text" name="ime_prezime" class="form-control @error('ime_prezime') is-invalid @enderror" value="{{ old('ime_prezime') }}">
            @error('ime_prezime')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Broj telefona</label>
            <input type="text" name="broj_telefona" class="form-control @error('broj_telefona') is-invalid @enderror" value="{{ old('broj_telefona') }}">
            @error('broj_telefona')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Korisničko ime</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Lozinka</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
            @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Uloga</label>
            <select name="role" class="form-control @error('role') is-invalid @enderror">
                <option value="">Odaberi</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="kupac" {{ old('role') === 'kupac' ? 'selected' : '' }}>Kupac</option>
                <option value="vozac" {{ old('role') === 'vozac' ? 'selected' : '' }}>Vozač</option>
                <option value="radnik" {{ old('role') === 'radnik' ? 'selected' : '' }}>Radnik</option>
            </select>
            @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        
        <button type="submit" class="btn btn-success">Kreiraj</button>
        <a href="{{ route('admin_users') }}" class="btn btn-secondary">Nazad</a>
    </form>
</div>
@endsection
