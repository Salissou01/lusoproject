<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;

// Page principale
Route::get('/', [ReservationController::class, 'index'])->name('plan');

// API pour sauvegarder
Route::post('/api/reservations', [ReservationController::class, 'store']);

// API pour récupérer l'état des places en temps réel
Route::get('/api/reservations/{zone}/{table}', [ReservationController::class, 'getPlaces']);

