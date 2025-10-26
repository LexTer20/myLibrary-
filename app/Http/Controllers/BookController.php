<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with('borrowings')->paginate(10);
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|string|max:20|unique:books,isbn',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1800|max:' . date('Y'),
            'genre' => 'required|string|max:100',
            'description' => 'nullable|string',
            'total_copies' => 'required|integer|min:1',
            'location' => 'nullable|string|max:100',
            'status' => 'required|in:available,unavailable,maintenance'
        ]);

        $bookData = $request->all();
        $bookData['available_copies'] = $request->total_copies;

        Book::create($bookData);
        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load('borrowings.student');
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'isbn' => 'required|string|max:20|unique:books,isbn,' . $book->id,
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1800|max:' . date('Y'),
            'genre' => 'required|string|max:100',
            'description' => 'nullable|string',
            'total_copies' => 'required|integer|min:1',
            'location' => 'nullable|string|max:100',
            'status' => 'required|in:available,unavailable,maintenance'
        ]);

        $bookData = $request->all();
        
        // Calculate new available copies
        $borrowedCount = $book->activeBorrowings()->count();
        $newAvailable = max(0, $request->total_copies - $borrowedCount);
        $bookData['available_copies'] = $newAvailable;

        $book->update($bookData);
        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        // Check if book has active borrowings
        if ($book->activeBorrowings()->count() > 0) {
            return redirect()->route('books.index')->with('error', 'Cannot delete book with active borrowings!');
        }

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}
