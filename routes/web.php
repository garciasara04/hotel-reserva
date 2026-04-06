<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;


Route::get('/', function () {
    return view('Bienvenidos');
});

// Route::get('/register',[RegisterController::class, 'index']);
//  Route::post('/register', [RegisterController::class, 'create']);
Route::get('/login',[LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store']);

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/home', function () {
    return view('home');
})->middleware('auth')->name('home');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');