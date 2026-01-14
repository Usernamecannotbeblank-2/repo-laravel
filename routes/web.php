<?php

use App\Http\Controllers\PorudzbinaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('/');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('register', App\Http\Controllers\Auth\RegisteredUserController::class);

Route::resource('login', App\Http\Controllers\Auth\AuthenticatedSessionController::class);

Route::get('/parkets', [App\Http\Controllers\ParketController::class, 'index'])->name('parkets.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('parkets', App\Http\Controllers\ParketController::class, ['except' => 'index']);

    Route::resource('zalihas', App\Http\Controllers\ZalihaController::class);

    Route::resource('porudzbinas', App\Http\Controllers\PorudzbinaController::class);

    Route::get('/porudzbine/kupca', [App\Http\Controllers\PorudzbinaController::class, 'kupac'])->name('porudzbine_kupca');
    Route::get('/isporuke/vozaca', [App\Http\Controllers\PorudzbinaController::class, 'vozac'])->name('porudzbine_vozaca');
    Route::get('/isporuke', [App\Http\Controllers\PorudzbinaController::class, 'vozac_index'])->name('porudzbine_vozaca_index');
    Route::patch('/update/porudzbine/{porudzbina}', [App\Http\Controllers\PorudzbinaController::class, 'vozac_update'])->name('porudzbine_vozac_update');

    Route::get('/porudzbinas/createe/{id}', [PorudzbinaController::class, 'createe'])->name('porudzbinas.createe');

    Route::resource('evidencijas', App\Http\Controllers\EvidencijaController::class);

    Route::resource('azuriranjes', App\Http\Controllers\AzuriranjeController::class);

    // Admin users routes
    Route::get('/admin/users', [ProfileController::class, 'users_index'])->name('admin_users');
    Route::get('/admin/users/create', [ProfileController::class, 'users_create'])->name('admin_users_create');
    Route::post('/admin/users', [ProfileController::class, 'users_store'])->name('admin_users_store');
    Route::get('/admin/users/{user}/edit', [ProfileController::class, 'users_edit'])->name('admin_users_edit');
    Route::put('/admin/users/{user}', [ProfileController::class, 'users_update'])->name('admin_users_update');
    Route::delete('/admin/users/{user}', [ProfileController::class, 'users_destroy'])->name('admin_users_destroy');

    // Admin parkets routes
    Route::get('/admin/parkets', [App\Http\Controllers\ParketController::class, 'parkets_index'])->name('admin_parkets');
    Route::get('/admin/parkets/create', [App\Http\Controllers\ParketController::class, 'parkets_create'])->name('admin_parkets_create');
    Route::post('/admin/parkets', [App\Http\Controllers\ParketController::class, 'parkets_store'])->name('admin_parkets_store');
    Route::get('/admin/parkets/{parket}/edit', [App\Http\Controllers\ParketController::class, 'parkets_edit'])->name('admin_parkets_edit');
    Route::put('/admin/parkets/{parket}', [App\Http\Controllers\ParketController::class, 'parkets_update'])->name('admin_parkets_update');
    Route::delete('/admin/parkets/{parket}', [App\Http\Controllers\ParketController::class, 'parkets_destroy'])->name('admin_parkets_destroy');

    // Admin zalihas and porudzbinas view routes
    Route::get('/admin/zalihas', [App\Http\Controllers\ZalihaController::class, 'admin_index'])->name('admin_zalihas');
    Route::get('/admin/porudzbinas', [PorudzbinaController::class, 'admin_index'])->name('admin_porudzbinas');
});


require __DIR__.'/auth.php';
