<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\ZoneController;
use App\Http\Controllers\Api\DelivererController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StatusHistoryController;
/*
|--------------------------------------------------------------------------
| API Routes - Flotte de Livraison
|--------------------------------------------------------------------------
*/

// Routes Publiques (sans authentification)
Route::post('/login', [AuthController::class, 'login']);

    // Utilisateur connecté
    Route::get('/me', function (Request $request) {
        return $request->user();
    });
Route::get('/zones', [ZoneController::class, 'index']);
Route::post('/zones', [ZoneController::class, 'store']);
Route::delete('/zones/{code_zone}', [ZoneController::class, 'destroy']);



Route::get('/vehicles', [VehicleController::class, 'index']);
Route::post('/vehicles', [VehicleController::class, 'store']);
Route::delete('/vehicles/{im_vehicule}', [VehicleController::class, 'destroy']);



Route::post('/login', [AuthController::class, 'login']);


Route::get('/status_histories', [StatusHistoryController::class, 'index']);
Route::get('/status_histories/course/{id_course}', [StatusHistoryController::class, 'byCourse']);
Route::post('/status_histories', [StatusHistoryController::class, 'store']);



Route::get('/deliverers', [DelivererController::class, 'index']);
Route::post('/deliverers', [DelivererController::class, 'store']);
Route::patch('/deliverers/{id_livreur}/toggle', [DelivererController::class, 'toggleStatus']);
Route::delete('/deliverers/{id_livreur}', [DelivererController::class, 'destroy']);


Route::get('/deliveries', [DeliveryController::class, 'index']);
Route::post('/deliveries', [DeliveryController::class, 'store']);
Route::patch('/deliveries/{id_course}/status', [DeliveryController::class, 'updateStatus']);
Route::delete('/deliveries/{id_course}', [DeliveryController::class, 'destroy']);

