<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\BookLoan;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class BookLoanManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $userId = '';
    
    // Borrow Form
    public $showBorrowForm = false;
    public $selectedUserId = '';
    public $selectedBookId = '';
    public $loanDays = 14;

    protected $rules = [
        'selectedUserId' => 'required|exists:users,id',
        'selectedBookId' => 'required|exists:books,id',
        'loanDays' => 'required|integer|min:1|max:30',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingUserId()
    {
        $this->resetPage();
    }

    public function openBorrowForm()
    {
        $this->resetBorrowForm();
        $this->showBorrowForm = true;
    }

    public function borrowBook()
    {
        $this->validate();

        $book = Book::find($this->selectedBookId);
        $user = User::find($this->selectedUserId);

        // Check if book is available
        if (!$book->isAvailable()) {
            session()->flash('error', 'Book is not available for loan.');
            return;
        }

        // Check if user already has this book on loan
        $existingLoan = BookLoan::where('user_id', $this->selectedUserId)
                               ->where('book_id', $this->selectedBookId)
                               ->where('status', 'borrowed')
                               ->exists();

        if ($existingLoan) {
            session()->flash('error', 'User already has this book on loan.');
            return;
        }

        // Check if user has too many active loans (maksimal 5)
        $activeLoanCount = BookLoan::where('user_id', $this->selectedUserId)
                                  ->where('status', 'borrowed')
                                  ->count();

        if ($activeLoanCount >= 5) {
            session()->flash('error', 'User has reached maximum loan limit (5 books).');
            return;
        }

        $loanDate = now();
        $dueDate = $loanDate->copy()->addDays($this->loanDays);

        BookLoan::create([
            'user_id' => $this->selectedUserId,
            'book_id' => $this->selectedBookId,
            'loan_date' => $loanDate,
            'due_date' => $dueDate,
            'status' => 'borrowed'
        ]);

        // Decrease available copies
        $book->decrementAvailableCopies();

        session()->flash('message', 'Book borrowed successfully!');
        $this->resetBorrowForm();
        $this->showBorrowForm = false;
    }

    public function returnBook(BookLoan $loan)
    {
        if ($loan->status !== 'borrowed') {
            session()->flash('error', 'Book is not currently borrowed.');
            return;
        }

        $loan->returnBook();
        session()->flash('message', 'Book returned successfully!');
    }

    public function extendLoan(BookLoan $loan, $days = 7)
    {
        if ($loan->status !== 'borrowed') {
            session()->flash('error', 'Can only extend active loans.');
            return;
        }

        $loan->update([
            'due_date' => $loan->due_date->addDays($days)
        ]);

        session()->flash('message', "Loan extended by {$days} days!");
    }

    public function deleteLoan(BookLoan $loan)
    {
        if ($loan->status === 'borrowed') {
            session()->flash('error', 'Cannot delete active loan. Please return the book first.');
            return;
        }

        $loan->delete();
        session()->flash('message', 'Loan record deleted successfully!');
    }

    public function resetBorrowForm()
    {
        $this->selectedUserId = '';
        $this->selectedBookId = '';
        $this->loanDays = 14;
        $this->resetErrorBag();
    }

    public function closeBorrowForm()
    {
        $this->showBorrowForm = false;
        $this->resetBorrowForm();
    }

    public function render()
    {
        $query = BookLoan::with(['user', 'book']);

        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            })->orWhereHas('book', function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('author', 'like', '%' . $this->search . '%')
                  ->orWhere('isbn', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }

        $loans = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get data for dropdowns
        $users = User::orderBy('name')->get();
        $availableBooks = Book::available()->orderBy('title')->get();

        return view('livewire.book-loan-management', [
            'loans' => $loans,
            'users' => $users,
            'availableBooks' => $availableBooks,
        ]);
    }
}
