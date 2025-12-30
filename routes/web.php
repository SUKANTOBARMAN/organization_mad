<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ReportController;

Route::get('/', [IndexController::class, 'home'])->name('home');
Route::get('/reports', [ReportController::class, 'reports'])->name('reports');
