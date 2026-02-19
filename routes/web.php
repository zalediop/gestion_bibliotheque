<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\UserController;

require __DIR__.'/auth.php';

// ══════════════════════════════════════════════════
// TOUTES LES ROUTES PROTÉGÉES
// ══════════════════════════════════════════════════
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Livres : CRUD complet (l'ordre est géré automatiquement) ──
    Route::resource('books', BookController::class);

    // ── Membres : CRUD complet ──
    Route::resource('members', MemberController::class);

    // ── Catégories ──
    Route::resource('categories', CategoryController::class)
         ->except(['create', 'show', 'edit']);

    // ── Emprunts ──
    Route::resource('loans', LoanController::class)
         ->only(['index', 'create', 'store', 'show']);

    // ── Retourner un livre ──
    Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])
         ->name('loans.return');
});

// ══════════════════════════════════════════════════
// ROUTES ADMIN UNIQUEMENT
// ══════════════════════════════════════════════════
Route::middleware(['auth', 'admin'])->group(function () {

    // ── Gestion des utilisateurs ──
    Route::resource('users', UserController::class);
});