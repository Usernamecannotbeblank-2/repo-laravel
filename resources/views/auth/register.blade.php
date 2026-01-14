@extends('layouts.main')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body">

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name (username) -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                {{ __('Name') }}
                            </label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                            >
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                {{ __('Email') }}
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                            >
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Ime i prezime -->
                        <div class="mb-3">
                            <label for="ime_prezime" class="form-label">
                                {{ __('Ime i prezime') }}
                            </label>
                            <input
                                id="ime_prezime"
                                type="text"
                                name="ime_prezime"
                                class="form-control @error('ime_prezime') is-invalid @enderror"
                                value="{{ old('ime_prezime') }}"
                                required
                            >
                            @error('ime_prezime')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Broj telefona -->
                        <div class="mb-3">
                            <label for="broj_telefona" class="form-label">
                                {{ __('Broj telefona') }}
                            </label>
                            <input
                                id="broj_telefona"
                                type="text"
                                name="broj_telefona"
                                class="form-control @error('broj_telefona') is-invalid @enderror"
                                value="{{ old('broj_telefona') }}"
                                required
                            >
                            @error('broj_telefona')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                {{ __('Password') }}
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                                autocomplete="new-password"
                            >
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">
                                {{ __('Confirm Password') }}
                            </label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                required
                                autocomplete="new-password"
                            >
                            @error('password_confirmation')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('login') }}" class="link-secondary">
                                {{ __('Already registered?') }}
                            </a>

                            <button type="submit" class="btn btn-primary">
                                {{ __('Register') }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
