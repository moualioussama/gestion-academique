<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClassementController;
use App\Http\Controllers\ReleveController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Dashboard and statistics
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/classement', [ClassementController::class, 'index'])->name('classement');

    // PDF
    Route::get('/etudiant/{id}/releve', [ReleveController::class, 'generate'])->name('releve.pdf');

    // Admin only - all CRUD
    Route::middleware('role:admin')->group(function () {
        Route::resource('etudiants', EtudiantController::class);
        Route::resource('classes', ClasseController::class);
        Route::resource('matieres', MatiereController::class);
        Route::resource('enseignants', EnseignantController::class);
    });

    // Enseignant - see only their subjects
    Route::middleware('role:enseignant')->group(function () {
        Route::get('/mes-matieres', [EnseignantController::class, 'mesMatieres'])->name('mes-matieres');
    });

    // Etudiant - see only their grades
    Route::middleware('role:etudiant')->group(function () {
        Route::get('/mes-notes', [EtudiantController::class, 'mesNotes'])->name('mes-notes');
    });
});
