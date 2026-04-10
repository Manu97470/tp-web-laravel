<?php

use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\TicketsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/projects', [ProjectsController::class, 'storeApi'])->name('api.projects.store');
    Route::get('/tickets', [TicketsController::class, 'indexApi'])->name('api.tickets.index');
    Route::post('/tickets', [TicketsController::class, 'storeApi'])->name('api.tickets.store');
    Route::post('/tickets/{id}/join', [TicketsController::class, 'joinApi'])->name('api.tickets.join');
    Route::delete('/tickets/{id}/remove-from-project', [TicketsController::class, 'removeFromProjectApi'])->name('api.tickets.remove-from-project');
    Route::put('/tickets/{id}', [TicketsController::class, 'updateApi'])->name('api.tickets.update');
    Route::delete('/tickets/{id}', [TicketsController::class, 'deleteApi'])->name('api.tickets.destroy');
});
