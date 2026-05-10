<?php

use App\Http\Controllers/SapaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sapa', [SapaController::class, 'index']);