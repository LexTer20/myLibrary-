@extends('layouts.app')

@section('title', 'Overdue Books - Library Management')

@section('content')
<div class="header">
    <h1>⚠️ Overdue Books</h1>
    <div class="header-actions">
        <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">All Borrowings</a>
        <a href="{{ route('dashboard') }}" class="btn btn-info">Dashboard</a>
    </div>
</div>
        
        @if($overdueBorrowings->count() > 0)
            <div class="overdue-summary">
                <div class="summary-card urgent">
                    <div class="summary-icon">⚠️</div>
                    <div class="summary-content">
                        <h2>{{ $overdueBorrowings->total() }} Overdue Books</h2>
                        <p>Books that are past their due date and need to be returned</p>
                    </div>
                </div>
            </div>

            <div class="overdue-table">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Book</th>
                            <th>Borrowed Date</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdueBorrowings as $borrowing)
                            <tr class="overdue-row">
                                <td>
                                    <div class="student-info">
                                        <strong>{{ $borrowing->student->fname }} {{ $borrowing->student->lname }}</strong>
                                        <span class="student-number">{{ $borrowing->student->studentNumber }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="book-info">
                                        <strong>{{ $borrowing->book->title }}</strong>
                                        <span class="book-author">by {{ $borrowing->book->author }}</span>
                                    </div>
                                </td>
                                <td>{{ $borrowing->borrowed_date->format('M d, Y') }}</td>
                                <td class="overdue">{{ $borrowing->due_date->format('M d, Y') }}</td>
                                <td class="overdue-days">{{ $borrowing->daysOverdue() }} days</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-info btn-sm">View</a>
                                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline-form">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" 
                                                    onclick="return confirm('Mark this book as returned?')">
                                                Return
                                            </button>
                                        </form>
                                        <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-warning btn-sm">Extend</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $overdueBorrowings->links() }}
            </div>
        @else
            <div class="no-overdue">
                <div class="no-overdue-icon">✅</div>
                <h3>No Overdue Books</h3>
                <p>All books are returned on time! Great job managing the library.</p>
                <a href="{{ route('borrowings.index') }}" class="btn btn-primary">View All Borrowings</a>
            </div>
        @endif
@endsection
