<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectSurfaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/submissions', [ProjectSurfaceController::class, 'submissions'])->name('submissions.index');
Route::get('/gis', [ProjectSurfaceController::class, 'gis'])->name('gis.index');
Route::get('/officer', [ProjectSurfaceController::class, 'officer'])->name('officer.dashboard');
