<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InschrijvingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/informatie/regels', 'informatie.regels')->name('informatie.regels');

Route::get('/fotogalerij', function () {
    $photos = collect(File::files(public_path('media')))
        ->filter(fn (SplFileInfo $file): bool => strtolower($file->getExtension()) === 'png')
        ->map(fn (SplFileInfo $file): string => asset('media/'.rawurlencode($file->getFilename())))
        ->values();

    return view('media', ['photos' => $photos]);
})->name('media');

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
