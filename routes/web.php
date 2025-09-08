<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;

Route::get('/', function () {
    return view('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
});

Route::get('/home', function () {
    return view('home'); 
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard'); 
})->name('dashboard');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
// Proses simpan data register
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

// Tampilkan form login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::resource('hospital', HospitalController::class);
Route::resource('patient', PatientController::class);

Route::middleware(['auth'])->group(function () {
    // Edit profile
Route::middleware('auth')->group(function () {
    // Edit profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // Update profile
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Update password
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
});
});
