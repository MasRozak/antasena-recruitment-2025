<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\Dashboard;
use App\Livewire\BookList;
use App\Livewire\BookLoanManagement;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Main Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    
    // Library Management Routes
    Route::get('/library/books', BookList::class)->name('books.index');
    Route::get('/library/loans', BookLoanManagement::class)->name('loans.index');
});

require __DIR__.'/auth.php';
