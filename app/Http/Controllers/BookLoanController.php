<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookLoan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class BookLoanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = BookLoan::with(['user', 'book']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->has('overdue') && $request->overdue == 'true') {
            $query->overdue();
        }

        $loans = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $loans,
            'message' => 'Loans retrieved successfully'
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'loan_days' => 'required|integer|min:1|max:30',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        $user = User::findOrFail($validated['user_id']);

        if (!$book->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Book is not available for loan'
            ], 422);
        }

        $existingLoan = BookLoan::where('user_id', $validated['user_id'])
                               ->where('book_id', $validated['book_id'])
                               ->where('status', 'borrowed')
                               ->first();

        if ($existingLoan) {
            return response()->json([
                'success' => false,
                'message' => 'User already has this book on loan'
            ], 422);
        }

        $activeLoanCount = BookLoan::where('user_id', $validated['user_id'])
                                  ->where('status', 'borrowed')
                                  ->count();

        if ($activeLoanCount >= 5) {
            return response()->json([
                'success' => false,
                'message' => 'User has reached maximum loan limit (5 books)'
            ], 422);
        }

        $loanDate = now();
        $dueDate = $loanDate->copy()->addDays($validated['loan_days']);

        $loan = BookLoan::create([
            'user_id' => $validated['user_id'],
            'book_id' => $validated['book_id'],
            'loan_date' => $loanDate,
            'due_date' => $dueDate,
            'status' => 'borrowed'
        ]);

        $book->decrementAvailableCopies();

        $loan->load(['user', 'book']);

        return response()->json([
            'success' => true,
            'data' => $loan,
            'message' => 'Book borrowed successfully'
        ], 201);
    }

    public function show(BookLoan $bookLoan): JsonResponse
    {
        $bookLoan->load(['user', 'book']);

        return response()->json([
            'success' => true,
            'data' => $bookLoan,
            'message' => 'Loan retrieved successfully'
        ]);
    }

    public function update(Request $request, BookLoan $bookLoan): JsonResponse
    {
        $validated = $request->validate([
            'due_date' => 'nullable|date|after:today',
            'status' => ['nullable', Rule::in(['borrowed', 'returned'])],
        ]);

        if (isset($validated['status']) && $validated['status'] === 'returned') {
            return $this->returnBook($bookLoan);
        }

        if (isset($validated['due_date'])) {
            $bookLoan->update(['due_date' => $validated['due_date']]);
        }

        return response()->json([
            'success' => true,
            'data' => $bookLoan->fresh(),
            'message' => 'Loan updated successfully'
        ]);
    }

    public function destroy(BookLoan $bookLoan): JsonResponse
    {
        if ($bookLoan->status === 'borrowed') {
            $bookLoan->book->incrementAvailableCopies();
        }

        $bookLoan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Loan deleted successfully'
        ]);
    }

    public function returnBook(BookLoan $bookLoan = null, Request $request = null): JsonResponse
    {
        if (!$bookLoan && $request) {
            $validated = $request->validate([
                'loan_id' => 'required|exists:book_loans,id'
            ]);
            $bookLoan = BookLoan::findOrFail($validated['loan_id']);
        }

        if ($bookLoan->status === 'returned') {
            return response()->json([
                'success' => false,
                'message' => 'Book has already been returned'
            ], 422);
        }

        $bookLoan->update([
            'return_date' => now(),
            'status' => 'returned'
        ]);

        $bookLoan->book->incrementAvailableCopies();

        return response()->json([
            'success' => true,
            'data' => $bookLoan->fresh(),
            'message' => 'Book returned successfully'
        ]);
    }

    public function extendLoan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'loan_id' => 'required|exists:book_loans,id',
            'days' => 'required|integer|min:1|max:14'
        ]);

        $loan = BookLoan::findOrFail($validated['loan_id']);

        if ($loan->status !== 'borrowed') {
            return response()->json([
                'success' => false,
                'message' => 'Only active loans can be extended'
            ], 422);
        }

        if ($loan->isOverdue()) {
            return response()->json([
                'success' => false,
                'message' => 'Overdue loans cannot be extended'
            ], 422);
        }

        $newDueDate = $loan->due_date->addDays($validated['days']);
        $loan->update(['due_date' => $newDueDate]);

        return response()->json([
            'success' => true,
            'data' => $loan->fresh(),
            'message' => 'Loan extended successfully'
        ]);
    }

    public function overdueLoans(): JsonResponse
    {
        $overdueLoans = BookLoan::overdue()->with(['user', 'book'])->get();

        return response()->json([
            'success' => true,
            'data' => $overdueLoans,
            'message' => 'Overdue loans retrieved successfully'
        ]);
    }
}