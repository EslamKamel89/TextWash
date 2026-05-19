<?php

use App\Http\Controllers\TextWashController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TextWashController::class, 'index']);
Route::post('/clean', [TextWashController::class, 'clean'])
    ->name('text.clean');
