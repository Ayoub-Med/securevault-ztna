<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('ztna')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard', ['user' => auth()->user()]))->name('dashboard');
});

Route::middleware('ztna')->group(function () {
    Route::get('/documents', [\App\Http\Controllers\DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [\App\Http\Controllers\DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [\App\Http\Controllers\DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [\App\Http\Controllers\DocumentController::class, 'destroy'])->name('documents.destroy');
});

Route::middleware(['ztna', 'role:admin,manager'])->group(function () {
    Route::get('/security', [\App\Http\Controllers\SecurityController::class, 'dashboard'])->name('security.dashboard');
});

Route::middleware(['ztna', 'role:admin'])->group(function () {
    Route::get('/audit', [\App\Http\Controllers\SecurityController::class, 'audit'])->name('security.audit');
});
