<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'student'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $books = Book::where('status', 'available')
            ->where('available_copies', '>', 0)
            ->get();
        $students = Student::all();
        return view('borrowings.create', compact('books', 'students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string'
        ]);

        $book = Book::findOrFail($request->book_id);
        $student = Student::findOrFail($request->student_id);

        // Check if book is available
        if (!$book->isAvailable()) {
            return redirect()->back()->with('error', 'Book is not available for borrowing!');
        }

        // Check if student can borrow more books
        if (!$student->canBorrow()) {
            return redirect()->back()->with('error', 'Student has reached the maximum borrowing limit (5 books)!');
        }

        // Create borrowing record
        $borrowing = Borrowing::create([
            'student_id' => $request->student_id,
            'book_id' => $request->book_id,
            'borrowed_date' => Carbon::today(),
            'due_date' => $request->due_date,
            'notes' => $request->notes
        ]);

        // Update book available copies
        $book->decrement('available_copies');

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'student']);
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'student']);
        return view('borrowings.edit', compact('borrowing'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string'
        ]);

        $borrowing->update([
            'due_date' => $request->due_date,
            'notes' => $request->notes
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Borrowing record updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status === 'borrowed') {
            return redirect()->route('borrowings.index')->with('error', 'Cannot delete active borrowing! Please return the book first.');
        }

        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('success', 'Borrowing record deleted successfully!');
    }

    /**
     * Return a book
     */
    public function return(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return redirect()->back()->with('error', 'This book is already returned!');
        }

        $borrowing->markAsReturned();
        return redirect()->route('borrowings.index')->with('success', 'Book returned successfully!');
    }

    /**
     * Show overdue books
     */
    public function overdue()
    {
        $overdueBorrowings = Borrowing::with(['book', 'student'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->orderBy('due_date', 'asc')
            ->paginate(15);
        
        return view('borrowings.overdue', compact('overdueBorrowings'));
    }

    /**
     * Show list of borrowers
     */
    public function borrowers()
    {
        $borrowers = Student::withCount(['borrowings as active_borrowings_count' => function($query) {
                $query->where('status', 'borrowed');
            }])
            ->with(['borrowings' => function($query) {
                $query->where('status', 'borrowed')->with('book');
            }])
            ->having('active_borrowings_count', '>', 0)
            ->orderBy('lname')
            ->orderBy('fname')
            ->paginate(15);
        
        return view('borrowings.borrowers', compact('borrowers'));
    }
}
