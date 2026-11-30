<?php

use App\Http\Controllers\AljabarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AljabarController::class, 'index'])->name('home');
Route::post('/hitung', [AljabarController::class, 'hitung'])->name('hitung');
