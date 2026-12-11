<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->get('/books/suggestions', [BookController::class, 'suggestions'])
    ->name('books.suggestions');

Route::resource('books', BookController::class);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('books', BookController::class)
        ->except(['destroy']);
    Route::resource('members', MemberController::class)
        ->except(['destroy']);
    Route::get('/borrowings/member-suggestions', [BorrowingController::class, 'memberSuggestions'])
        ->name('borrowings.member-suggestions');
    Route::get('/borrowings/book-suggestions', [BorrowingController::class, 'bookSuggestions'])
        ->name('borrowings.book-suggestions');
    Route::resource('borrowings', BorrowingController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
        ->name('borrowings.return');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');
});
