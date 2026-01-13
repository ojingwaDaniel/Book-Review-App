<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class,"index"])->name("book.index");

Route::resource('books', BookController::class);
Route::resource("books.reviews", ReviewController::class)->only("create","store")->scoped([
    "reviews"=> "books"
]);
