<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\BookLoan;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::available()->count(),
            'total_users' => User::count(),
            'active_loans' => BookLoan::where('status', 'borrowed')->count(),
            'overdue_loans' => BookLoan::whereDate('due_date', '<', now())
                                     ->where('status', 'borrowed')->count(),
            'total_loans' => BookLoan::count(),
        ];

        // Recent loans
        $recentLoans = BookLoan::with(['user', 'book'])
                              ->orderBy('created_at', 'desc')
                              ->limit(5)
                              ->get();

        // Overdue loans
        $overdueLoans = BookLoan::with(['user', 'book'])
                               ->whereDate('due_date', '<', now())
                               ->where('status', 'borrowed')
                               ->orderBy('due_date', 'asc')
                               ->limit(5)
                               ->get();

        // Popular books (most borrowed)
        $popularBooks = Book::withCount(['bookLoans'])
                           ->orderBy('book_loans_count', 'desc')
                           ->limit(5)
                           ->get();

        return view('livewire.dashboard', [
            'stats' => $stats,
            'recentLoans' => $recentLoans,
            'overdueLoans' => $overdueLoans,
            'popularBooks' => $popularBooks,
        ]);
    }
}
