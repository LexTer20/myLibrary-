<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} - Library Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 {{ $book->title }}</h1>
            <div class="header-actions">
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Edit Book</a>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to Books</a>
            </div>
        </div>
        
        <div class="book-detail-container">
            <div class="book-info">
                <div class="book-header">
                    <h2>{{ $book->title }}</h2>
                    <span class="book-status status-{{ $book->status }}">{{ ucfirst($book->status) }}</span>
                </div>
                
                <div class="book-details-grid">
                    <div class="detail-item">
                        <label>Author:</label>
                        <span>{{ $book->author }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <label>ISBN:</label>
                        <span>{{ $book->isbn }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <label>Publisher:</label>
                        <span>{{ $book->publisher }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <label>Publication Year:</label>
                        <span>{{ $book->publication_year }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <label>Genre:</label>
                        <span>{{ $book->genre }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <label>Total Copies:</label>
                        <span>{{ $book->total_copies }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <label>Available Copies:</label>
                        <span class="available-count">{{ $book->available_copies }}</span>
                    </div>
                    
                    @if($book->location)
                    <div class="detail-item">
                        <label>Location:</label>
                        <span>{{ $book->location }}</span>
                    </div>
                    @endif
                </div>

                @if($book->description)
                <div class="book-description">
                    <h3>Description</h3>
                    <p>{{ $book->description }}</p>
                </div>
                @endif
            </div>

            <div class="borrowing-history">
                <h3>Borrowing History</h3>
                
                @if($book->borrowings->count() > 0)
                    <div class="borrowings-list">
                        @foreach($book->borrowings as $borrowing)
                            <div class="borrowing-item">
                                <div class="borrowing-info">
                                    <strong>{{ $borrowing->student->fname }} {{ $borrowing->student->lname }}</strong>
                                    <span class="student-number">({{ $borrowing->student->studentNumber }})</span>
                                </div>
                                <div class="borrowing-dates">
                                    <span class="borrowed-date">Borrowed: {{ $borrowing->borrowed_date->format('M d, Y') }}</span>
                                    <span class="due-date {{ $borrowing->isOverdue() ? 'overdue' : '' }}">
                                        Due: {{ $borrowing->due_date->format('M d, Y') }}
                                    </span>
                                    @if($borrowing->returned_date)
                                        <span class="returned-date">Returned: {{ $borrowing->returned_date->format('M d, Y') }}</span>
                                    @endif
                                </div>
                                <div class="borrowing-status">
                                    <span class="status status-{{ $borrowing->status }}">
                                        {{ ucfirst($borrowing->status) }}
                                        @if($borrowing->isOverdue())
                                            ({{ $borrowing->daysOverdue() }} days overdue)
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="no-borrowings">
                        <p>No borrowing history for this book.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
