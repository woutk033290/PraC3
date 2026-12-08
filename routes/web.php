<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InschrijvingController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/informatie/regels', 'informatie.regels')->name('informatie.regels');

Route::get('/informatie/contact', function () {
    return view('informatie.contact');
})->name('informatie.contact');

Route::get('/informatie/contact/inschrijven', function () {
    return view('informatie.inschrijven');
})->name('informatie.inschrijven');

Route::post('/informatie/contact/inschrijven', [InschrijvingController::class, 'opslaan'])
    ->name('informatie.inschrijven.opslaan');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class)
        ->only(['index', 'create', 'store']);
});

require __DIR__.'/auth.php';
