<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Borrowing - Library Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📖 New Borrowing</h1>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Back to Borrowings</a>
        </div>
        
        <div class="form-container">
            <form action="{{ route('borrowings.store') }}" method="POST">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="student_id">Student *</label>
                        <select id="student_id" name="student_id" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" 
                                        {{ old('student_id') == $student->id ? 'selected' : '' }}
                                        data-can-borrow="{{ $student->canBorrow() ? 'true' : 'false' }}"
                                        data-borrowed-count="{{ $student->activeBorrowings()->count() }}">
                                    {{ $student->lname }}, {{ $student->fname }} {{ $student->mi }} 
                                    ({{ $student->studentNumber }})
                                    @if(!$student->canBorrow())
                                        - Max borrowings reached ({{ $student->activeBorrowings()->count() }}/5)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="book_id">Book *</label>
                        <select id="book_id" name="book_id" required>
                            <option value="">Select Book</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" 
                                        {{ old('book_id') == $book->id ? 'selected' : '' }}
                                        data-available="{{ $book->isAvailable() ? 'true' : 'false' }}">
                                    {{ $book->title }} by {{ $book->author }}
                                    ({{ $book->available_copies }}/{{ $book->total_copies }} available)
                                    @if(!$book->isAvailable())
                                        - Not Available
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="due_date">Due Date *</label>
                        <input type="date" id="due_date" name="due_date" 
                               value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" 
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        @error('due_date')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                        <small class="help-text">Default borrowing period is 14 days</small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" 
                              placeholder="Enter any additional notes (optional)" 
                              rows="3">{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Borrowing Rules -->
                <div class="borrowing-rules">
                    <h3>Borrowing Rules</h3>
                    <ul>
                        <li>Students can borrow up to 5 books at a time</li>
                        <li>Default borrowing period is 14 days</li>
                        <li>Books must be returned on or before the due date</li>
                        <li>Overdue books may result in borrowing restrictions</li>
                    </ul>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Borrowing</button>
                    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add some basic validation
        document.getElementById('student_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const canBorrow = selectedOption.getAttribute('data-can-borrow') === 'true';
            
            if (!canBorrow) {
                alert('This student has reached the maximum borrowing limit (5 books).');
            }
        });

        document.getElementById('book_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const isAvailable = selectedOption.getAttribute('data-available') === 'true';
            
            if (!isAvailable) {
                alert('This book is not available for borrowing.');
            }
        });
    </script>
</body>
</html>
