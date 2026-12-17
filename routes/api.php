<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarImageController;



Route::get('/cars/main_images', [CarImageController::class, 'main']);

Route::get('/cars/{car_id}/images', [CarImageController::class, 'index']);

Route::apiResource('cars', CarController::class)->except(['update']);


Route::get('/images/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*');


Route::post('cars', [CarController::class, 'store']);
Route::put('cars/{car}', [CarController::class, 'update']);
Route::delete('/images/{carImage}', [CarImageController::class, 'destroy']);

