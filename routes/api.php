<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BookLoanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Books API Routes
Route::apiResource('books', BookController::class);

// Book Loans API Routes
Route::apiResource('book-loans', BookLoanController::class);

// Additional Book Loan Routes
Route::prefix('book-loans')->group(function () {
    Route::post('{bookLoan}/return', [BookLoanController::class, 'returnBook']);
    Route::get('overdue', [BookLoanController::class, 'overdue']);
});

// User Loans Routes
Route::get('users/{user}/loans', [BookLoanController::class, 'userLoans']);