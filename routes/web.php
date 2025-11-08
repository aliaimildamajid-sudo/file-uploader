<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileUploadController;

Route::get('/uploads', [FileUploadController::class, 'index'])->name('uploads.index');
Route::post('/uploads', [FileUploadController::class, 'store'])->name('uploads.store');
Route::get('/uploads/status', [FileUploadController::class, 'status'])->name('uploads.status');
