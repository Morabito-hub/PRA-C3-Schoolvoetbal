
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SchoolRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin: inschrijvingen beheren
    Route::get('/admin/inschrijvingen', [SchoolRegistrationController::class, 'index'])
        ->name('admin.school-registrations.index');
});

require __DIR__.'/auth.php';
