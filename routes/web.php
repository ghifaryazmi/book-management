<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Livewire\Authors\Index as AuthorsIndex;
use App\Livewire\Books\Index as BooksIndex;
use App\Livewire\Publishers\Index as PublishersIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/api-docs', fn () => redirect('/api/documentation'))->name('api.docs');

Route::middleware('api.token')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/publishers', PublishersIndex::class)->name('publishers.index');
    Route::get('/authors', AuthorsIndex::class)->name('authors.index');
    Route::get('/books', BooksIndex::class)->name('books.index');
});
