<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FilmController::class, 'index']);

Route::get('/add', [FilmController::class, 'create']); // Show the form for creating a new film

Route::post('/store', [FilmController::class, 'store']); // Store a newly created film

Route::get('/edit/{id}', [FilmController::class, 'edit']); // Show the form for editing a film

Route::put('/update/{id}', [FilmController::class, 'update']); // Update a film

Route::get('/film/delete/{id}', [FilmController::class, 'destroy']); // Delete a film
