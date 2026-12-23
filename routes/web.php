<?php

use App\Http\Controllers\BestiaryController;
use App\Http\Controllers\EffectController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TrackerController;
use Illuminate\Support\Facades\Route;

// Auth
Route::controller(RegisteredUserController::class)->group(function () {
    Route::get('/register', 'create');
    Route::post('/register', 'store');
});

Route::controller(SessionController::class)->group(function () {
    Route::get('/login', 'create')->name('login');
    Route::post('/login', 'store');
    Route::post('/logout', 'destroy')->middleware('auth');
});

Route::get('/', function () {
    return view('home');
});

Route::controller(TrackerController::class)->group(function () {
    Route::get('/tracker', 'index')->middleware('auth');
});

Route::controller(EffectController::class)->group(function () {
    Route::get('/effects', 'index')->middleware('auth');
    Route::get('/effects/create', 'create')->middleware('auth');
    Route::get('/effects/{effect}', 'show')->middleware('auth');
    Route::get('/effects/{effect}/edit', 'edit')->middleware('auth');

    Route::patch('/effects/{effect}', 'update')->middleware('auth');
    Route::delete('/effects/{effect}', 'destroy')->middleware('auth');
    Route::post('/effects', 'store')->middleware('auth');
});

Route::controller(BestiaryController::class)->group(function () {
    Route::get('/bestiary/templates', 'index')->middleware('auth');
    Route::get('/bestiary/templates/create', 'create')->middleware('auth');
    Route::get('/bestiary/templates/{template}', 'show')->middleware('auth');
    Route::get('/bestiary/templates/{template}/edit', 'edit')->middleware('auth');

    Route::patch('/bestiary/templates/{template}', 'update')->middleware('auth');
    Route::delete('/bestiary/templates/{template}', 'destroy')->middleware('auth');
    Route::post('/bestiary/templates', 'store')->middleware('auth');
});
