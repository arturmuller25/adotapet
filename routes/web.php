<?php

use App\Http\Controllers\AdocaoController;
use App\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PetController::class, 'index'])->name('pets.index');
Route::post('/pets', [PetController::class, 'store'])->name('pets.store');
Route::post('/adocoes', [AdocaoController::class, 'store'])->name('adocao.store');
