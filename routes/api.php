<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StickerController;

Route::post('/signup', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);


Route::get('getSticker/{order}', [StickerController::class, 'getSticker']);
Route::get('getRandomSticker', [StickerController::class, 'getRandomSticker']);
Route::get('openPackage', [StickerController::class, 'package']);
Route::get('getAlbum', [StickerController::class, 'showAlbum']);
Route::get('getHandled', [StickerController::class, 'handledStickers']);
Route::post('trade', [StickerController::class, 'trade']);
Route::post('/pinSticker', [StickerController::class, 'pinSticker']);
Route::get('/getTeam/{team}', [StickerController::class, 'getTeam']);
