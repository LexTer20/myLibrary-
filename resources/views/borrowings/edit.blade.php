<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Borrowing - Library Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📖 Edit Borrowing</h1>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Back to Borrowings</a>
        </div>
        
        <div class="form-container">
            <form action="{{ route('borrowings.update', $borrowing->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="borrowing-info-display">
                    <div class="info-card">
                        <h3>Student</h3>
                        <p><strong>{{ $borrowing->student->fname }} {{ $borrowing->student->mi }} {{ $borrowing->student->lname }}</strong></p>
                        <p>{{ $borrowing->student->studentNumber }}</p>
                    </div>
                    
                    <div class="info-card">
                        <h3>Book</h3>
                        <p><strong>{{ $borrowing->book->title }}</strong></p>
                        <p>by {{ $borrowing->book->author }}</p>
                    </div>
                    
                    <div class="info-card">
                        <h3>Borrowed Date</h3>
                        <p>{{ $borrowing->borrowed_date->format('F d, Y') }}</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="due_date">Due Date *</label>
                    <input type="date" id="due_date" name="due_date" 
                           value="{{ old('due_date', $borrowing->due_date->format('Y-m-d')) }}" 
                           min="{{ $borrowing->borrowed_date->format('Y-m-d') }}" required>
                    @error('due_date')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    <small class="help-text">
                        Current due date: {{ $borrowing->due_date->format('F d, Y') }}
                        @if($borrowing->isOverdue())
                            <span class="overdue-warning">(Currently {{ $borrowing->daysOverdue() }} days overdue)</span>
                        @endif
                    </small>
                </div>

                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" 
                              placeholder="Enter any additional notes (optional)" 
                              rows="4">{{ old('notes', $borrowing->notes) }}</textarea>
                    @error('notes')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Borrowing</button>
                    <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
