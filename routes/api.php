<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/* --- Routes Publiques --- */
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/* --- Routes Protégées (Token Sanctum requis) --- */
Route::middleware('auth:sanctum')->group(function () {
    
    // Récupérer les infos de l'utilisateur connecté
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'roles' => $request->user()->getRoleNames(), // Affiche ses rôles
        ]);
    });

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);

    /* --- Routes réservées à l'ADMIN --- */
    // Note : Le middleware 'role:admin' vient du package Spatie
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return response()->json(['message' => 'Bienvenue, Administrateur !']);
        });
    });
    // Mot de passe oublié
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');

});
