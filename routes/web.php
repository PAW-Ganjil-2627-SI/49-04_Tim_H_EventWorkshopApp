<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'pengguna') {
        return redirect()->route('pengguna.dashboard');
    }

    abort(403, 'Role tidak dikenali.');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->middleware('role:admin')->name('admin.dashboard');

    // Modul Master Event
    Route::resource('admin/events', EventController::class)
        ->middleware('role:admin')
        ->names('admin.events');

    // Dashboard Pengguna
    Route::get('/pengguna/dashboard', function () {
        return view('pengguna.dashboard');
    })->middleware('role:pengguna')->name('pengguna.dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';

