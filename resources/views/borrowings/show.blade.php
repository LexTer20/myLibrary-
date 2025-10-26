<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrowing Details - Library Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📖 Borrowing Details</h1>
            <div class="header-actions">
                @if($borrowing->status === 'borrowed')
                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-success" 
                                onclick="return confirm('Mark this book as returned?')">
                            Return Book
                        </button>
                    </form>
                    <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-warning">Edit</a>
                @endif
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Back to Borrowings</a>
            </div>
        </div>
        
        <div class="borrowing-detail-container">
            <div class="borrowing-info">
                <div class="info-section">
                    <h2>Student Information</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Name:</label>
                            <span>{{ $borrowing->student->fname }} {{ $borrowing->student->mi }} {{ $borrowing->student->lname }}</span>
                        </div>
                        <div class="info-item">
                            <label>Student Number:</label>
                            <span>{{ $borrowing->student->studentNumber }}</span>
                        </div>
                        <div class="info-item">
                            <label>Email:</label>
                            <span>{{ $borrowing->student->email ?: 'Not provided' }}</span>
                        </div>
                        <div class="info-item">
                            <label>Contact:</label>
                            <span>{{ $borrowing->student->contactNumber ?: 'Not provided' }}</span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h2>Book Information</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Title:</label>
                            <span>{{ $borrowing->book->title }}</span>
                        </div>
                        <div class="info-item">
                            <label>Author:</label>
                            <span>{{ $borrowing->book->author }}</span>
                        </div>
                        <div class="info-item">
                            <label>ISBN:</label>
                            <span>{{ $borrowing->book->isbn }}</span>
                        </div>
                        <div class="info-item">
                            <label>Genre:</label>
                            <span>{{ $borrowing->book->genre }}</span>
                        </div>
                        <div class="info-item">
                            <label>Publisher:</label>
                            <span>{{ $borrowing->book->publisher }}</span>
                        </div>
                        <div class="info-item">
                            <label>Year:</label>
                            <span>{{ $borrowing->book->publication_year }}</span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h2>Borrowing Details</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Borrowed Date:</label>
                            <span>{{ $borrowing->borrowed_date->format('F d, Y') }}</span>
                        </div>
                        <div class="info-item">
                            <label>Due Date:</label>
                            <span class="{{ $borrowing->isOverdue() ? 'overdue' : '' }}">
                                {{ $borrowing->due_date->format('F d, Y') }}
                                @if($borrowing->isOverdue())
                                    ({{ $borrowing->daysOverdue() }} days overdue)
                                @endif
                            </span>
                        </div>
                        @if($borrowing->returned_date)
                        <div class="info-item">
                            <label>Returned Date:</label>
                            <span>{{ $borrowing->returned_date->format('F d, Y') }}</span>
                        </div>
                        @endif
                        <div class="info-item">
                            <label>Status:</label>
                            <span class="status status-{{ $borrowing->status }}">
                                {{ ucfirst($borrowing->status) }}
                            </span>
                        </div>
                        @if($borrowing->notes)
                        <div class="info-item full-width">
                            <label>Notes:</label>
                            <span>{{ $borrowing->notes }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="borrowing-actions">
                <h3>Quick Actions</h3>
                <div class="action-buttons">
                    <a href="{{ route('students.show', $borrowing->student) }}" class="btn btn-info">
                        View Student Profile
                    </a>
                    <a href="{{ route('books.show', $borrowing->book) }}" class="btn btn-info">
                        View Book Details
                    </a>
                    @if($borrowing->status === 'borrowed')
                        <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-warning">
                            Extend Due Date
                        </a>
                    @endif
                </div>

                @if($borrowing->status === 'borrowed' && $borrowing->isOverdue())
                    <div class="overdue-notice">
                        <h4>⚠️ Overdue Notice</h4>
                        <p>This book is {{ $borrowing->daysOverdue() }} days overdue. Please contact the student to return the book.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
