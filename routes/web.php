<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Tout ce qui suit passe par Cloudflare Access (middleware ztna)
Route::middleware('ztna')->group(function () {
    // Page des comptes en attente d'approbation (les autres pages y redirigent)
    Route::get('/pending', function () {
        $user = auth()->user();

        if ($user->status === 'active') {
            return redirect()->route('dashboard');
        }

        return view('pending', ['user' => $user]);
    })->name('pending');

    Route::get('/dashboard', fn () => view('dashboard', ['user' => auth()->user()]))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
});

// Pages protégées par une permission (donnée par le rôle ou par un administrateur)
Route::middleware(['ztna', 'role:security.view'])->group(function () {
    Route::get('/security', [SecurityController::class, 'dashboard'])->name('security.dashboard');
});

Route::middleware(['ztna', 'role:audit.view'])->group(function () {
    Route::get('/audit', [SecurityController::class, 'audit'])->name('security.audit');
});

// Gestion des utilisateurs : administrateurs seulement
Route::middleware(['ztna', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{target}', [UserController::class, 'update'])->name('users.update');
});
