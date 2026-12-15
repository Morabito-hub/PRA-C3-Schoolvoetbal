<?php

use App\Http\Controllers\Admin\MatchResultController;
use App\Http\Controllers\Admin\PoolController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SchoolRegistrationController;
use App\Http\Controllers\Admin\TournamentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolRegistrationFormController;
use App\Http\Controllers\StandingsController;
use App\Http\Controllers\TournamentTimeSlotController;
use App\Models\SchoolRegistration;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// Inschrijfformulier (publiek toegankelijk)
Route::get('/inschrijven', [SchoolRegistrationFormController::class, 'create'])
    ->name('inschrijven');

// Standen en eindrangschikking (publiek toegankelijk)
Route::get('/standen', [StandingsController::class, 'index'])->name('standings.index');
Route::get('/toernooien/{tournament}/standen', [StandingsController::class, 'show'])->name('standings.show');

// Dashboard
Route::get('/dashboard', function () {
    $registrations = auth()->user()?->isAdmin()
        ? SchoolRegistration::with(['school', 'tournament'])
            ->latest('registered_at')
            ->paginate(10)
        : null;

    return view('dashboard', compact('registrations'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes waarvoor je ingelogd moet zijn
Route::middleware('auth')->group(function () {
    // Profiel beheren
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inschrijvingen beheren
    Route::get('/admin/inschrijvingen', [SchoolRegistrationController::class, 'index'])
        ->name('admin.school-registrations.index');
});

Route::middleware(['auth', 'admin'])->prefix('beheer')->name('admin.')->group(function () {
    Route::get('/', [TournamentController::class, 'index'])->name('tournaments.index');
    Route::post('/toernooien/{tournament}/zichtbaarheid', [TournamentController::class, 'updateResultsVisibility'])
        ->name('tournaments.results-visibility');

    // Tijdsloten beheren
    Route::post('/tijdsloten', [TournamentTimeSlotController::class, 'store'])
        ->name('tijdsloten.store');
    Route::delete('/tijdsloten/{tournamentTimeSlot}', [TournamentTimeSlotController::class, 'destroy'])
        ->name('tijdsloten.destroy');

    Route::get('/toernooien/{tournament}/poules', [PoolController::class, 'index'])->name('pools.index');
    Route::post('/toernooien/{tournament}/poules', [PoolController::class, 'store'])->name('pools.store');
    Route::post('/toernooien/{tournament}/poules/publiceren', [PoolController::class, 'publish'])->name('pools.publish');

    Route::get('/toernooien/{tournament}/schema', [ScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/toernooien/{tournament}/schema', [ScheduleController::class, 'store'])->name('schedule.store');
    Route::post('/toernooien/{tournament}/schema/publiceren', [ScheduleController::class, 'publish'])->name('schedule.publish');

    Route::get('/toernooien/{tournament}/uitslagen', [MatchResultController::class, 'index'])->name('results.index');
    Route::post('/toernooien/{tournament}/wedstrijden/{match}/uitslag', [MatchResultController::class, 'store'])->name('results.store');
    Route::post('/toernooien/{tournament}/wedstrijden/{match}/no-show', [MatchResultController::class, 'storeNoShow'])->name('results.no-show');
});

require __DIR__.'/auth.php';
