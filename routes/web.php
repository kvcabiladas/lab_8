<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;

// Homepage -> Redirect logic
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('posts.index');
    }
    return redirect()->route('login');
})->name('home');

// Guest Routes (Register & Login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegistrationController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegistrationController::class, 'processRegistration'])->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated Routes (Logout & Blog)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protect all post routes
    Route::resource('posts', PostController::class);
});
