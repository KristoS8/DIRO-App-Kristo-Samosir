<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;

Route::get('/', [HomeController::class, 'show']);


Route::post('/confirmReservation', [ReservationController::class, 'store']);
Route::get('/reservation', [ReservationController::class, 'show']);
Route::put('/confirmReservation/{id}', [ReservationController::class, 'update']);
Route::delete('/confirmReservation/{id}', [ReservationController::class, 'destroy']);

Route::get('/available-timeslots', [ReservationController::class, 'availableTimeslots']);
Route::get('/available-courts', [ReservationController::class, 'availableCourts']);
