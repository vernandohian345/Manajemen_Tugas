<?php

use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;


Route::get('/', function(){
    return view('welcome');
})->name('welcome');

// Login
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');

// logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['checkLogin'])->group(function () {
// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Users
Route::get('users', [UserController::class, 'index'])->name('users');
Route::get('users/create', [UserController::class, 'create'])->name('usersCreate');
Route::post('users/store', [UserController::class, 'store'])->name('usersStore');
Route::get('users/edit/{id}', [UserController::class, 'edit'])->name('usersEdit');
Route::post('users/update/{id}', [UserController::class, 'update'])->name('usersUpdate');
Route::get('users/destroy/{id}', [UserController::class, 'destroy'])->name('usersDestroy');

// Tugas
Route::get('tugas', [TugasController::class, 'index'])->name('tugas');

});


