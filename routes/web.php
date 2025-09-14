<?php

use App\Http\Controllers\uploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/upload', 'upload');
Route::post('/upload', [uploadController::class, 'upload']);
