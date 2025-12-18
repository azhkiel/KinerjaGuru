<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherImportController;
use App\Http\Controllers\AhpController;
use App\Http\Controllers\TopsisController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |-----------------------
    | DATA GURU & NILAI
    |-----------------------
    */
    Route::get('/data', [TeacherController::class, 'index'])
        ->name('data');

    Route::post('/data', [TeacherController::class, 'store'])
        ->name('data.store');

    Route::get('/data/{teacher}/edit', [TeacherController::class, 'edit'])
        ->name('data.edit');

    Route::put('/data/{teacher}', [TeacherController::class, 'update'])
        ->name('data.update');

    Route::delete('/data/{teacher}', [TeacherController::class, 'destroy'])
        ->name('data.destroy');

    /*
    |-----------------------
    | IMPORT DATA
    |-----------------------
    */
    Route::post('/teachers/import', [TeacherImportController::class, 'import'])
        ->name('teachers.import');

    /*
    |-----------------------
    | AHP
    |-----------------------
    */
    Route::get('/ahp', [AhpController::class, 'index'])
        ->name('ahp');

    Route::post('/ahp', [AhpController::class, 'calculate'])
        ->name('ahp.calculate');

    /*
    |-----------------------
    | TOPSIS
    |-----------------------
    */
    Route::get('/topsis', [TopsisController::class, 'index'])
        ->name('topsis');

    /*
    |-----------------------
    | PROFILE
    |-----------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
