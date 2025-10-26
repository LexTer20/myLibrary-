<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_students' => Student::count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_books' => Borrowing::where('status', 'borrowed')
                ->where('due_date', '<', Carbon::today())
                ->count(),
            'available_books' => Book::where('status', 'available')
                ->where('available_copies', '>', 0)
                ->count(),
            'total_borrowings' => Borrowing::count()
        ];

        $recent_borrowings = Borrowing::with(['book', 'student'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $overdue_borrowings = Borrowing::with(['book', 'student'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        $popular_books = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recent_borrowings', 'overdue_borrowings', 'popular_books'));
    }
}
