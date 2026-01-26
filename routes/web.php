<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('simulateurcarplan');
});

Route::get('/simulateur', function () {
    return view('simulateurcarplan');
});

Route::get('/register', function () {
    return redirect('/simulateur');
})->name('register');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

Route::post('/logout', function () {
    auth()->logout();
    return redirect('/simulateur');
})->name('logout');

Route::post('/contact', [ContactController::class, 'sendEmail']);
