<?php

use App\Http\Controllers\PowerController;
use Illuminate\Support\Facades\Route;

Route::post('/poweron', [PowerController::class, 'powerOn']);
Route::post('/poweroff', [PowerController::class, 'powerOff']);
Route::get('/health', [PowerController::class, 'health']);
