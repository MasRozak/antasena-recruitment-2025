<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Component;
use Livewire\WithPagination;

class BookList extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $availableOnly = false;
    
    public $showForm = false;
    public $editingBookId = null;
    public $title = '';
    public $author = '';
    public $isbn = '';
    public $description = '';
    public $bookStatus = 'available';
    public $available_copies = 1;

    protected $rules = [
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'isbn' => 'required|string|max:255',
        'description' => 'nullable|string',
        'bookStatus' => 'required|in:available,unavailable,maintenance',
        'available_copies' => 'required|integer|min:0',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingAvailableOnly()
    {
        $this->resetPage();
    }

    public function openCreateForm()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEditForm($bookId)
    {
        $book = Book::find($bookId);
        if (!$book) {
            session()->flash('error', 'Book not found.');
            return;
        }
        
        $this->editingBookId = $book->id;
        $this->title = $book->title;
        $this->author = $book->author;
        $this->isbn = $book->isbn;
        $this->description = $book->description;
        $this->bookStatus = $book->status;
        $this->available_copies = $book->available_copies;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'author' => $this->author,
            'isbn' => $this->isbn,
            'description' => $this->description,
            'status' => $this->bookStatus,
            'available_copies' => $this->available_copies,
        ];

        if ($this->editingBookId) {
            $book = Book::find($this->editingBookId);
            
            // Custom validation for unique ISBN when editing
            $existingBook = Book::where('isbn', $this->isbn)
                              ->where('id', '!=', $this->editingBookId)
                              ->first();
            
            if ($existingBook) {
                $this->addError('isbn', 'The ISBN has already been taken.');
                return;
            }
            
            $book->update($data);
            session()->flash('message', 'Book updated successfully!');
        } else {
            // Check ISBN uniqueness for new book
            if (Book::where('isbn', $this->isbn)->exists()) {
                $this->addError('isbn', 'The ISBN has already been taken.');
                return;
            }
            
            Book::create($data);
            session()->flash('message', 'Book created successfully!');
        }

        $this->resetForm();
        $this->showForm = false;
    }

    public function delete($bookId)
    {
        $book = Book::find($bookId);
        if (!$book) {
            session()->flash('error', 'Book not found.');
            return;
        }

        // Check if book has active loans
        if ($book->bookLoans()->where('status', 'borrowed')->exists()) {
            session()->flash('error', 'Cannot delete book with active loans.');
            return;
        }

        $book->delete();
        session()->flash('message', 'Book deleted successfully!');
    }

    public function resetForm()
    {
        $this->editingBookId = null;
        $this->title = '';
        $this->author = '';
        $this->isbn = '';
        $this->description = '';
        $this->bookStatus = 'available';
        $this->available_copies = 1;
        $this->resetErrorBag();
    }

    public function closeForm()
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function render()
    {
        $query = Book::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('author', 'like', '%' . $this->search . '%')
                  ->orWhere('isbn', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->availableOnly) {
            $query->available();
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.book-list', [
            'books' => $books
        ]);
    }
}
