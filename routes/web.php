<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCopyController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\AdminReturnReviewController;
use App\Http\Controllers\InventoryTransactionController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LowStockController;
// Login page
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Process login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

// Protected routes
Route::middleware('auth')->group(function () {

    // Category management: Admin and Librarian
    Route::middleware('role:admin,librarian')->group(function () {
        Route::get('/low-stock', [LowStockController::class, 'index'])
         ->name('low-stock.index');

        // Book Management
        Route::resource('books', BookController::class)
            ->except(['show']);

        // Category Management
        Route::resource('categories', CategoryController::class)
        ->except(['show']);

        // Author Management
        Route::resource('authors', AuthorController::class)
        ->except(['show']);

        // Publisher Management
        Route::resource('publishers', PublisherController::class)
        ->except(['show']);

        // Book Copy Management
        Route::resource('book-copies', BookCopyController::class)
        ->except(['show']);

        // Borrowing Management
        Route::resource('borrowings', BorrowingController::class);

        // Returning Management
        Route::get('/returns', [ReturnController::class, 'index'])
        ->name('returns.index');

        Route::post('/returns/{borrowingItem}/complete', [ReturnController::class, 'complete'])
            ->name('returns.complete');

        Route::post(
            '/returns/{borrowingItem}/complete-no-return',
            [ReturnController::class, 'completeNoReturn']
        )->name('returns.complete-no-return');

        // Admin Inventory Transactions
        Route::middleware(['auth', 'role:admin'])->group(function () {
            Route::get('/admin/inventory-transactions',
                [InventoryTransactionController::class, 'index'])
                ->name('admin.inventory-transactions.index');
        });

        // Librarian Inventory Transactions
        Route::middleware(['auth', 'role:librarian'])->group(function () {
            Route::get('/librarian/inventory-transactions',
                [InventoryTransactionController::class, 'index'])
                ->name('librarian.inventory-transactions.index');
        });

        // Member Management
        Route::resource('members', MemberController::class);

       
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Admin pages
    Route::middleware('role:admin')->group(function () {
            Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.dashboard');


        

        Route::get('/admin/return-reviews', [
            AdminReturnReviewController::class,
            'index'
        ])->name('admin.return-reviews.index');

        Route::post('/admin/return-reviews/{returnReview}/approve', [
            AdminReturnReviewController::class,
            'approve'
        ])->name('admin.return-reviews.approve');

        Route::post('/admin/return-reviews/{returnReview}/reject', [
            AdminReturnReviewController::class,
            'reject'
        ])->name('admin.return-reviews.reject');

         Route::post('/members/{member}/blacklist', [MemberController::class, 'blacklist'])
            ->name('members.blacklist');

        Route::post('/members/{member}/reactivate', [MemberController::class, 'reactivate'])
            ->name('members.reactivate');

        Route::post('/members/{member}/set-inactive', [MemberController::class, 'setInactive'])
            ->name('members.set-inactive');

    });

    // Librarian pages
    Route::middleware('role:librarian')->group(function () {

        Route::get('/librarian/dashboard', [AuthController::class, 'librarianDashboard'])
            ->middleware(['auth', 'role:librarian'])
            ->name('librarian.dashboard');
        

    

    });

});