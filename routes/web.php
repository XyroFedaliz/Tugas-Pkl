<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

Route::get('/', [LaporanController::class, 'index']);
Route::get('/download-db', [LaporanController::class, 'downloadDatabase']);
