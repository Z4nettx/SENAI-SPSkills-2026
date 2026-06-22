<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnimalController;
Route::get('/', function () {
    $routes = Route::getRoutes();
    return view('welcome', compact('routes'));
});
Route::get('/login', [UserController::class, 'loginForm'])->middleware('guest');
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::get('/animals', [AnimalController::class, 'index'])->middleware('auth');
Route::get('/animals/new', [AnimalController::class, 'create'])->name('animals.create')->middleware('auth');
Route::post('/animals/new', [AnimalController::class, 'store'])->name('animals.store')->middleware('auth');
Route::get('/animals/edit/{animal}', [AnimalController::class, 'edit'])->name('animals.edit')->middleware('auth');
Route::get('/animals/show/{animal}', [AnimalController::class, 'show'])->name('animals.show')->middleware('auth');
Route::put('/animals/edit/{animal}', [AnimalController::class, 'update'])->name('animals.update')->middleware('auth');
Route::get('/animals.json', [AnimalController::class, 'indexJson']);
Route::get('/animals.json/{name}', [AnimalController::class, 'showJson']);
Route::delete('/animals/destroy/{animal}', [AnimalController::class, 'destroy'])->name('animals.destroy')->middleware('auth');
Route::delete('/animals/destroy/{animal}', [AnimalController::class, 'destroy'])->name('animals.destroy')->middleware('auth');
Route::post('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');

