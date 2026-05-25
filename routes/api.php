<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\ShelfController;
use App\Http\Controllers\Api\NoteController;

Route::apiResource('books', BookController::class);

Route::apiResource('shelves', ShelfController::class);

Route::apiResource('notes', NoteController::class);