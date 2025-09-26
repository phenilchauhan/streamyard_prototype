<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\VideoController;

Route::get('/', [StreamController::class, 'index']);
Route::get('/stream/{id}', [StreamController::class, 'show']);
Route::post('/stream/create', [StreamController::class, 'create']);
Route::post('/video/upload', [VideoController::class, 'upload']);
Route::post('/stream/schedule', [StreamController::class, 'schedule']);
