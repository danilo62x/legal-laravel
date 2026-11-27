<?php

use App\Http\Controllers\AppCaseController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (escritório) ────────────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/areas', [SiteController::class, 'areas'])->name('areas');
Route::get('/equipe', [SiteController::class, 'team'])->name('team');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only, mock) ─────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (advogado/equipe — auth-gated, mock) ────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/processos', [AppCaseController::class, 'cases'])->name('app.cases');
    Route::get('/app/prazos', [AppCaseController::class, 'deadlines'])->name('app.deadlines');
    Route::get('/app/audiencias', [AppCaseController::class, 'hearings'])->name('app.hearings');
    Route::get('/app/clientes', [AppCaseController::class, 'clients'])->name('app.clients');
    Route::get('/app/financeiro', [AppCaseController::class, 'finance'])->name('app.finance');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
