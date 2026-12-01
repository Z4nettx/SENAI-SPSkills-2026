<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TurismController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});
Route::post('/login', [AuthController::class, 'login']);
Route::get('/admin', function () {
    return view('admin/index');
});
Route::resource('/admin/events', EventController::class)->middleware('admin-perm');
Route::resource('/admin/turism', TurismController::class)->middleware('admin-perm');
