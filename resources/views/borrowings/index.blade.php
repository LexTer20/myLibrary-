@extends('layouts.app')

@section('title', 'Borrowing Management - Library System')

@section('content')
<div class="header">
    <h1>📖 Borrowing Management</h1>
    <div class="header-actions">
        <a href="{{ route('borrowings.create') }}" class="add-button">New Borrowing</a>
        <a href="{{ route('borrowings.borrowers') }}" class="btn btn-info">View Borrowers</a>
        <a href="{{ route('borrowings.overdue') }}" class="btn btn-warning">Overdue Books</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
    </div>
</div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($borrowings->count() > 0)
            <div class="borrowings-table">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Book</th>
                            <th>Borrowed Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowings as $borrowing)
                            <tr class="{{ $borrowing->isOverdue() ? 'overdue-row' : '' }}">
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
                                <td class="{{ $borrowing->isOverdue() ? 'overdue' : '' }}">
                                    {{ $borrowing->due_date->format('M d, Y') }}
                                    @if($borrowing->isOverdue())
                                        <br><small>({{ $borrowing->daysOverdue() }} days overdue)</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="status status-{{ $borrowing->status }}">
                                        {{ ucfirst($borrowing->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-info btn-sm">View</a>
                                        @if($borrowing->status === 'borrowed')
                                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline-form">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" 
                                                        onclick="return confirm('Mark this book as returned?')">
                                                    Return
                                                </button>
                                            </form>
                                            <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-warning btn-sm">Edit</a>
                                        @endif
                                        @if($borrowing->status === 'returned')
                                            <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" class="inline-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('Delete this borrowing record?')">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $borrowings->links() }}
            </div>
        @else
            <div class="no-borrowings">
                <div class="no-borrowings-icon">📖</div>
                <h3>No borrowing records found</h3>
                <p>Start by creating a new borrowing record!</p>
                <a href="{{ route('borrowings.create') }}" class="add-button">Create First Borrowing</a>
            </div>
        @endif
@endsection
