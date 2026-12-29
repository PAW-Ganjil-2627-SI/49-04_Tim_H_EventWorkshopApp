<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketCategoryController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\EventController;

use App\Models\Speaker;
use App\Models\Event;
use App\Models\Peserta;
use App\Models\TicketCategory;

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

        $totalEvent = Event::count();
        $totalPeserta = Peserta::count();
        $totalSpeakers = Speaker::count();
        $totalKategori = TicketCategory::count();

        return view('admin.dashboard', compact(
            'totalEvent',
            'totalPeserta',
            'totalSpeakers',
            'totalKategori'
        ));

    })->middleware('role:admin')->name('admin.dashboard');

    Route::resource('admin/events', EventController::class)
        ->middleware('role:admin')
        ->names('admin.events');

    Route::get('/pengguna/dashboard', function () {
        return view('pengguna.dashboard');
    })->middleware('role:pengguna')->name('pengguna.dashboard');

    Route::resource('speakers', SpeakerController::class)
        ->middleware('role:admin');

    Route::resource('peserta', PesertaController::class)
        ->parameters(['peserta' => 'peserta'])
        ->middleware('role:admin');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('ticket-categories', TicketCategoryController::class);
        });

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';


