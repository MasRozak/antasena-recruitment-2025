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

        $loans = $query->orderBy('created_at', 'desc')
                      ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $loans,
            'message' => 'Book loans retrieved successfully'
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
                               ->exists();

        if ($existingLoan) {
            return response()->json([
                'success' => false,
                'message' => 'User already has this book on loan'
            ], 422);
        }

        // Check if user has too many active loans (maksimal 5)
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

        // Decrease available copies
        $book->decrementAvailableCopies();

        $loan->load(['user', 'book']);

        return response()->json([
            'success' => true,
            'data' => $loan,
            'message' => 'Book borrowed successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(BookLoan $bookLoan): JsonResponse
    {
        $bookLoan->load(['user', 'book']);

        return response()->json([
            'success' => true,
            'data' => $bookLoan,
            'message' => 'Book loan retrieved successfully'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BookLoan $bookLoan): JsonResponse
    {
        $validated = $request->validate([
            'due_date' => 'sometimes|required|date|after:loan_date',
            'status' => ['sometimes', 'required', Rule::in(['borrowed', 'returned', 'overdue'])],
        ]);

        $bookLoan->update($validated);

        $bookLoan->load(['user', 'book']);

        return response()->json([
            'success' => true,
            'data' => $bookLoan,
            'message' => 'Book loan updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BookLoan $bookLoan): JsonResponse
    {
        // Only allow deletion if loan is returned
        if ($bookLoan->status === 'borrowed') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete active loan. Please return the book first.'
            ], 422);
        }

        $bookLoan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book loan record deleted successfully'
        ]);
    }

    /**
     * Return a book.
     */
    public function returnBook(BookLoan $bookLoan): JsonResponse
    {
        if ($bookLoan->status !== 'borrowed') {
            return response()->json([
                'success' => false,
                'message' => 'Book is not currently borrowed'
            ], 422);
        }

        $bookLoan->returnBook();
        $bookLoan->load(['user', 'book']);

        return response()->json([
            'success' => true,
            'data' => $bookLoan,
            'message' => 'Book returned successfully'
        ]);
    }

    /**
     * Get overdue loans.
     */
    public function overdue(Request $request): JsonResponse
    {
        $overdueLoans = BookLoan::with(['user', 'book'])
                               ->overdue()
                               ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $overdueLoans,
            'message' => 'Overdue loans retrieved successfully'
        ]);
    }

    /**
     * Get user's loan history.
     */
    public function userLoans(User $user, Request $request): JsonResponse
    {
        $loans = BookLoan::with('book')
                        ->where('user_id', $user->id)
                        ->orderBy('created_at', 'desc')
                        ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $loans,
            'message' => 'User loan history retrieved successfully'
        ]);
    }
}
