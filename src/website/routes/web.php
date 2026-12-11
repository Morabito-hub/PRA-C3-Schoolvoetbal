
<?php

use App\Http\Controllers\Admin\TournamentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SchoolRegistrationController;
use App\Http\Controllers\TournamentTimeSlotController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolRegistrationFormController;

// Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// Inschrijfformulier (publiek toegankelijk)
Route::get('/inschrijven', [SchoolRegistrationFormController::class, 'create'])
    ->name('inschrijven');
// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes waarvoor je ingelogd moet zijn
Route::middleware('auth')->group(function () {

    // Profiel beheren
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Inschrijvingen beheren
    Route::get('/admin/inschrijvingen', [SchoolRegistrationController::class, 'index'])
        ->name('admin.school-registrations.index');

    // Tijdsloten beheren
    Route::post('/beheer/tijdsloten', [TournamentTimeSlotController::class, 'store'])
        ->name('beheer.tijdsloten.store');

    Route::delete('/beheer/tijdsloten/{tournamentTimeSlot}', [TournamentTimeSlotController::class, 'destroy'])
        ->name('beheer.tijdsloten.destroy');

    // Toernooien beheren
    Route::get('/admin/toernooien', [TournamentController::class, 'index'])
        ->name('admin.tournaments.index');
});

// Login- en registratieroutes
require __DIR__.'/auth.php';
