<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InschrijvingController;

Route::get('/', function () {
    return view('home');
});

Route::view('/spelregels', 'spelregels')->name('spelregels');

Route::get('/informatie/contact', function () {
    return view('informatie.contact');
})->name('informatie.contact');

Route::get('/informatie/contact/inschrijven', function () {
    return view('informatie.inschrijven');
})->name('informatie.inschrijven');

Route::post('/informatie/contact/inschrijven', [InschrijvingController::class, 'opslaan'])
    ->name('informatie.inschrijven.opslaan');
