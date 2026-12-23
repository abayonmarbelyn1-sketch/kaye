
<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Dashboard')->name('home');

Route::inertia('/dashboard', 'Dashboard')->name('dashboard');

Route::apiResource('students', \App\Http\Controllers\StudentController::class);

require __DIR__.'/settings.php';
