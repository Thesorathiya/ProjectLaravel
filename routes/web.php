<?php

use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

/* Employee Management Routes */
Route::resource('employees', EmployeeController::class);

/* Show Login Page */
Route::get('/', function () {
    return view('auth.login');
});

/* Also allow /login to show page */
Route::get('/login', function () {
    return view('auth.login');
});

/* Handle Login Form Submit */
Route::post('/login', [AdminAuthController::class, 'login'])->name('login');

/* Dashboard */
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('emp', function () {
    return view('emp');
});