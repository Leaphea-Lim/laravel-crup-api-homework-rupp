<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return Book::with('shelf', 'notes')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'genre' => 'nullable|string',
            'status' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'favorite' => 'boolean',
            'shelf_id' => 'nullable|exists:shelves,id',
        ]);

        $book = Book::create($validated);

        return response()->json([
            'message' => 'Book created successfully',
            'data' => $book
        ], 201);
    }

    public function show(string $id)
    {
        return Book::with('shelf', 'notes')->findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'genre' => 'nullable|string',
            'status' => 'sometimes|required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'favorite' => 'boolean',
            'shelf_id' => 'nullable|exists:shelves,id',
        ]);

        $book->update($validated);

        return response()->json([
            'message' => 'Book updated successfully',
            'data' => $book
        ]);
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        $book->delete();

        return response()->json([
            'message' => 'Book deleted successfully'
        ]);
    }
}