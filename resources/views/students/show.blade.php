<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - {{ $student->fname }} {{ $student->lname }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👤 Student Profile</h1>
            <div class="header-actions">
                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit Student</a>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
            </div>
        </div>
        
        <div class="student-detail-container">
            <div class="student-info">
                <div class="info-section">
                    <h2>Personal Information</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Student Number:</label>
                            <span>{{ $student->studentNumber }}</span>
                        </div>
                        <div class="info-item">
                            <label>Full Name:</label>
                            <span>{{ $student->fname }} {{ $student->mi }} {{ $student->lname }}</span>
                        </div>
                        <div class="info-item">
                            <label>Email:</label>
                            <span>{{ $student->email ?: 'Not provided' }}</span>
                        </div>
                        <div class="info-item">
                            <label>Contact Number:</label>
                            <span>{{ $student->contactNumber ?: 'Not provided' }}</span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h2>Borrowing History</h2>
                    @if($student->borrowings->count() > 0)
                        <div class="borrowings-list">
                            @foreach($student->borrowings as $borrowing)
                                <div class="borrowing-item">
                                    <div class="book-info">
                                        <strong>{{ $borrowing->book->title }}</strong>
                                        <span class="author">by {{ $borrowing->book->author }}</span>
                                    </div>
                                    <div class="borrowing-details">
                                        <span class="status status-{{ $borrowing->status }}">
                                            {{ ucfirst($borrowing->status) }}
                                        </span>
                                        <span class="date">
                                            Borrowed: {{ $borrowing->borrowed_date->format('M d, Y') }}
                                        </span>
                                        @if($borrowing->status === 'borrowed')
                                            <span class="due-date {{ $borrowing->isOverdue() ? 'overdue' : '' }}">
                                                Due: {{ $borrowing->due_date->format('M d, Y') }}
                                                @if($borrowing->isOverdue())
                                                    ({{ $borrowing->daysOverdue() }} days overdue)
                                                @endif
                                            </span>
                                        @elseif($borrowing->returned_date)
                                            <span class="returned-date">
                                                Returned: {{ $borrowing->returned_date->format('M d, Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="borrowing-actions">
                                        <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-sm btn-info">View Details</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-borrowings">
                            <p>This student has no borrowing history.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="student-actions">
                <h3>Quick Actions</h3>
                <div class="action-buttons">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                        Edit Student Information
                    </a>
                    <a href="{{ route('borrowings.create') }}?student={{ $student->id }}" class="btn btn-success">
                        Create New Borrowing
                    </a>
                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Are you sure you want to delete this student? This will also delete all their borrowing records.')">
                            Delete Student
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
