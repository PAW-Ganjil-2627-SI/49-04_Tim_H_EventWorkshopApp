<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketCategoryController;
use Illuminate\Support\Facades\Route;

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
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->middleware('role:admin')->name('admin.dashboard');

    Route::get('/pengguna/dashboard', function () {
        return view('pengguna.dashboard');
    })->middleware('role:pengguna')->name('pengguna.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modul C - Kategori Tiket
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('ticket-categories', TicketCategoryController::class);
    });
});

require __DIR__.'/auth.php';


