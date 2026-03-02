<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EtudiantController as ApiEtudiantController;
use App\Http\Controllers\Api\ClasseController as ApiClasseController;
use App\Http\Controllers\Api\MatiereController as ApiMatiereController;
use App\Http\Controllers\Api\EnseignantController as ApiEnseignantController;

Route::middleware('api')->group(function () {
    // API Routes
    Route::apiResource('etudiants', ApiEtudiantController::class);
    Route::apiResource('classes', ApiClasseController::class);
    Route::apiResource('matieres', ApiMatiereController::class);
    Route::apiResource('enseignants', ApiEnseignantController::class);
});
