<?php

use App\Http\Controllers\TicketsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/tickets', [TicketsController::class, 'indexApi'])->name('api.tickets.index');
    Route::post('/tickets', [TicketsController::class, 'storeApi'])->name('api.tickets.store');
    Route::put('/tickets/{id}', [TicketsController::class, 'updateApi'])->name('api.tickets.update');
    Route::delete('/tickets/{id}', [TicketsController::class, 'deleteApi'])->name('api.tickets.destroy');
});
