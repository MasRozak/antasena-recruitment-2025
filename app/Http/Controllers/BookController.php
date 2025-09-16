<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Book::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('available') && $request->available == 'true') {
            $query->available();
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $books = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $books,
            'message' => 'Books retrieved successfully'
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(['available', 'unavailable', 'maintenance'])],
            'available_copies' => 'required|integer|min:0',
        ]);

        $book = Book::create($validated);

        return response()->json([
            'success' => true,
            'data' => $book,
            'message' => 'Book created successfully'
        ], 201);
    }

    public function show(Book $book): JsonResponse
    {
        $book->load('bookLoans.user');

        return response()->json([
            'success' => true,
            'data' => $book,
            'message' => 'Book retrieved successfully'
        ]);
    }

    public function update(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'isbn' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('books', 'isbn')->ignore($book->id)],
            'description' => 'nullable|string',
            'status' => ['sometimes', 'required', Rule::in(['available', 'unavailable', 'maintenance'])],
            'available_copies' => 'sometimes|required|integer|min:0',
        ]);

        $book->update($validated);

        return response()->json([
            'success' => true,
            'data' => $book->fresh(),
            'message' => 'Book updated successfully'
        ]);
    }

    public function destroy(Book $book): JsonResponse
    {
        if ($book->bookLoans()->where('status', 'borrowed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete book with active loans'
            ], 422);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully'
        ]);
    }
}
