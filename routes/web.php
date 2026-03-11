<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketsController;

Route::get('/', [LoginController::class, 'index'])->name('login');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/tickets', [TicketsController::class, 'index'])->name('tickets');
Route::get('/tickets/create', [TicketsController::class, 'create'])->name('tickets.create');
Route::post('/tickets/create', [TicketsController::class, 'store'])->name('tickets.store');    
Route::get('/projects', function() {
   abort(404); // Placeholder for projects page, replace with actual logic
})->name('projects');
Route::get('/settings', function() {
   abort(404); // Placeholder for settings page, replace with actual logic
})->name('settings');