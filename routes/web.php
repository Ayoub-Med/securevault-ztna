<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Tout ce qui suit passe par Cloudflare Access (middleware ztna)
Route::middleware('ztna')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard', ['user' => auth()->user()]))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
});

Route::middleware(['ztna', 'role:admin,manager'])->group(function () {
    Route::get('/security', [SecurityController::class, 'dashboard'])->name('security.dashboard');
});

Route::middleware(['ztna', 'role:admin'])->group(function () {
    Route::get('/audit', [SecurityController::class, 'audit'])->name('security.audit');
});
