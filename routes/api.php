<?php

use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserCollectionController;
use Illuminate\Support\Facades\Route;

Route::get('/users/{user}/collection', [UserCollectionController::class, 'show'])
    ->whereNumber('user')
    ->name('users.collection.show');
Route::post('/users/{user}/collection', [UserCollectionController::class, 'store'])
    ->whereNumber('user')
    ->name('users.collection.store');
Route::delete('/users/{user}/collection/{media}', [UserCollectionController::class, 'destroy'])
    ->whereNumber('user')
    ->whereNumber('media')
    ->name('users.collection.destroy');

Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media']);
