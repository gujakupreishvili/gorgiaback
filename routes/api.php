<?php

use App\Http\Controllers\NoteController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::controller(UserController::class)->group(function () {
    Route::post('/register', 'register' )->name('register');
    Route::post('/login', 'login' )->name('login');
});
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('notes', NoteController::class);
});