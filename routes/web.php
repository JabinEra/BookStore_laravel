<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Route::get('/', function () {
//     return view('index');
// });
Route::get('/',[BookController::class,'index'])->name('books.index');

Route::get('/{id}/show',[BookController::class,'show'])->name('books.show');

Route::get('/{id}/edit',[BookController::class,'edit'])->name('books.edit');
Route::put('/{id}/update',[BookController::class,'update'])->name('books.update');

Route::get('/create',[BookController::class,'create'])->name('books.create');
Route::post('/create',[BookController::class,'store'])->name('books.store');

Route::delete('books/{id}/destroy',[BookController::class,'destroy'])->name('books.destroy');





