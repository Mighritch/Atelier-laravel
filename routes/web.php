<?php

use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\ArticleController;
use App\Http\Middleware\CheckAge;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/advisor', [AdvisorController::class, 'show'])
    ->middleware(CheckAge::class)
    ->name('advisor.show');

Route::get('/acces-refuse', function () {
    return view('acces_refuse');
})->name('access.denied');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');