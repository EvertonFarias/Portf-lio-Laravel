<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ProjectController;

// home
Route::get('/', [PortfolioController::class, 'index'])->name('index');


Route::get('/login', function () {
    return view('welcome');
})->name('welcome');

// Rotas de autenticação
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// auth
Route::middleware('auth')->group(function () {
  
    Route::get('/dashboard', [PortfolioController::class, 'dashboard'])->name('dashboard');
    
   
    Route::resource('skills', SkillController::class);
    

    Route::resource('projects', ProjectController::class);
});