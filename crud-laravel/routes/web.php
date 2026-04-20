<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rutas protegidas con login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Perfil Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Cars
    Route::resource('cars', CarController::class);

    // CRUD Brands
    Route::resource('brands', BrandController::class);

    // CRUD Tags
    Route::resource('tags', TagController::class);
});

require __DIR__.'/auth.php';