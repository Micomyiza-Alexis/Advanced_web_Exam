<?php

use App\\Http\\Controllers\\StudentController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/', fn () => redirect()->route('students.index'));

Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');

Route::post('/students/store', [StudentController::class, 'store'])
    ->name('students.store');

Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');
