<?php

use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\AuthorController;

/* ROOT → LOGIN */
Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::prefix('admin')->group(function () {

    // AUTH
    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('admin.login');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.submit');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    Route::middleware('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        // BOOKS
        Route::get('/books', [BookController::class, 'index'])->name('admin.books.index');
        Route::get('/books/create', [BookController::class, 'create'])->name('admin.books.create');
        Route::post('/books/store', [BookController::class, 'store'])->name('admin.books.store');
        Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('admin.books.edit');
        Route::put('/books/{book}/update', [BookController::class, 'update'])->name('admin.books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('admin.books.destroy');

        // USERS
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/{id}/block', [UserController::class, 'block'])->name('admin.users.block');
        Route::get('/users/{id}/unblock', [UserController::class, 'unblock'])->name('admin.users.unblock');
        Route::get('/users/{id}/delete', [UserController::class, 'delete'])->name('admin.users.delete');

        // ORDERS
        Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
        Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('admin.orders.updateStatus');

        // AUTHORS
        Route::get('/authors', [AuthorController::class, 'index'])->name('admin.authors.index');
        Route::get('/authors/create', [AuthorController::class, 'create'])->name('admin.authors.create');
        Route::post('/authors', [AuthorController::class, 'store'])->name('admin.authors.store');
        Route::get('/authors/{author}/edit', [AuthorController::class, 'edit'])->name('admin.authors.edit');
        Route::put('/authors/{author}', [AuthorController::class, 'update'])->name('admin.authors.update');
        Route::delete('/authors/{author}', [AuthorController::class, 'destroy'])->name('admin.authors.destroy');

        // REVENUE
        Route::get('/revenue', [OrderController::class, 'revenueReport'])
            ->name('admin.revenue');
    });
});
