<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

Route::get('/', [SiteController::class, 'index'])->name('home');
Route::get('/sobre', [SiteController::class, 'sobre'])->name('sobre');
Route::get('/produtos', [SiteController::class, 'produtos'])->name('produtos');
Route::get('/contato', [SiteController::class, 'contato'])->name('contato');
Route::get('/avaliacao', [SiteController::class, 'avaliacao'])->name('avaliacao');
