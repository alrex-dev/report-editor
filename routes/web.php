<?php

use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

// Route::get('/about', function () {
//     return Inertia::render('about');
// })->name('about');

Route::inertia('/', 'dashboard')->name('home');

Route::inertia('/dashboard', 'dashboard')->name('dashboard');