@extends('layouts.main')

@section('content')
<div class="container py-5">

    <!-- Page header -->
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-semibold">
                {{ __('Profile') }}
            </h2>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Update profile information -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update password -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete user -->
            <div class="card shadow-sm">
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

