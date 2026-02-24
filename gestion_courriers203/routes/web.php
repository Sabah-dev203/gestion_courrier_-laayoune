<?php

use App\Http\Controllers\ServiceController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\CourrierController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\NotificationController;

Route::apiResource('services', ServiceController::class);
Route::apiResource('employers', EmployerController::class);
Route::apiResource('courriers', CourrierController::class);
Route::apiResource('documents', DocumentController::class);
Route::apiResource('historiques', HistoriqueController::class);
Route::apiResource('notifications', NotificationController::class);



