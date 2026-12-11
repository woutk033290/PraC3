<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\InschrijvingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\BeheerInschrijvingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MediaController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/informatie/regels', 'informatie.regels')
    ->name('informatie.regels');


Route::get('/fotogalerij', function () {

    $map = public_path('media');

    $photos = collect(File::files($map))
        ->filter(fn(SplFileInfo $file): bool => in_array(
            strtolower($file->getExtension()),
            ['png', 'jpg', 'jpeg', 'gif', 'webp']
        ))
        ->map(fn(SplFileInfo $file): string => asset(
            'media/' . rawurlencode($file->getFilename())
        ))
        ->values();

    return view('media', ['photos' => $photos]);
})->name('media');


Route::get('/informatie/contact', function () {
    return view('informatie.contact');
})->name('informatie.contact');


// Inschrijfformulier
Route::get('/informatie/contact/inschrijven', [InschrijvingController::class, 'formulier'])
    ->name('informatie.inschrijven');

Route::post('/informatie/contact/inschrijven', [InschrijvingController::class, 'opslaan'])
    ->name('informatie.inschrijven.opslaan');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/wedstrijden/schema', function () {
    return view('schema');
})->middleware(['auth', 'verified'])->name('schema');

Route::get('/wedstrijden/uitslagen', function () {
    return view('uitslagen');
})->middleware(['auth', 'verified'])->name('uitslagen');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class)
        ->only(['index', 'create', 'store']);

    // Toernooi configuratie
    Route::get('/beheer/toernooi-config', [TournamentController::class, 'index'])
        ->name('beheer.toernooi-config');

    Route::post('/beheer/toernooi-config', [TournamentController::class, 'store'])
        ->name('beheer.toernooi-config.store');

    Route::patch('/beheer/toernooi-config/{tournament}/toggle', [TournamentController::class, 'toggle'])
        ->name('beheer.toernooi-config.toggle');

    Route::delete('/beheer/toernooi-config/{tournament}', [TournamentController::class, 'destroy'])
        ->name('beheer.toernooi-config.destroy');

    Route::patch('/beheer/toernooi-config/{tournament}/deadline', [TournamentController::class, 'updateDeadline'])
        ->name('beheer.toernooi-config.deadline');

    // Inschrijvingen beheren
    Route::get('/beheer/inschrijvingen', [BeheerInschrijvingController::class, 'index'])
        ->name('beheer.inschrijvingen');

    Route::post('/beheer/inschrijvingen/{team}/accepteren', [BeheerInschrijvingController::class, 'accepteren'])
        ->name('beheer.inschrijvingen.accepteren');

    Route::delete('/beheer/inschrijvingen/{team}', [BeheerInschrijvingController::class, 'verwijderen'])
        ->name('beheer.inschrijvingen.verwijderen');

    // Media beheren
    Route::get('/beheer/media', [MediaController::class, 'index'])
        ->name('beheer.media');

    Route::post('/beheer/media', [MediaController::class, 'store'])
        ->name('beheer.media.store');

    Route::delete('/beheer/media/{filename}', [MediaController::class, 'destroy'])
        ->name('beheer.media.destroy');
});

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');
Route::middleware(['auth'])->group(function () {
    Route::get('/contactberichten', [ContactController::class, 'index'])
        ->name('contact.index');

    Route::delete('/contactberichten/{id}', [ContactController::class, 'destroy'])
        ->name('contact.destroy');
});



require __DIR__ . '/auth.php';
