<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PointageController;

// 1. Route pour afficher le formulaire (GET)
Route::get('/', [PointageController::class, 'create'])->name('pointages.create');

// 2. Route pour traiter le formulaire (POST)
Route::post('/pointages', [PointageController::class, 'store'])->name('pointages.store');

// 3. Route index standard (Optionnelle pour éviter les erreurs de retour)
Route::get('/pointages', function() { return redirect()->route('pointages.create'); })->name('pointages.index');