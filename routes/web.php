<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\Admin\BookController;

Route::prefix('admin')->name('admin.')->group(function () {
    // Kitap listesi sayfa görünümü
    Route::view('/books', 'admin.books.index')->name('books.index');

    // AJAX CRUD endpointleri
    Route::get('/books/list', [BookController::class, 'list'])->name('books.list');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});
