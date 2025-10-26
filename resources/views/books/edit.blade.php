<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book - Library Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Edit Book</h1>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to Books</a>
        </div>
        
        <div class="form-container">
            <form action="{{ route('books.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="isbn">ISBN *</label>
                        <input type="text" id="isbn" name="isbn" 
                               value="{{ old('isbn', $book->isbn) }}" 
                               placeholder="Enter ISBN (e.g., 978-0-123456-78-9)" 
                               required maxlength="20">
                        @error('isbn')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" 
                               value="{{ old('title', $book->title) }}" 
                               placeholder="Enter book title" 
                               required maxlength="255">
                        @error('title')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="author">Author *</label>
                        <input type="text" id="author" name="author" 
                               value="{{ old('author', $book->author) }}" 
                               placeholder="Enter author name" 
                               required maxlength="255">
                        @error('author')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="publisher">Publisher *</label>
                        <input type="text" id="publisher" name="publisher" 
                               value="{{ old('publisher', $book->publisher) }}" 
                               placeholder="Enter publisher name" 
                               required maxlength="255">
                        @error('publisher')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="publication_year">Publication Year *</label>
                        <input type="number" id="publication_year" name="publication_year" 
                               value="{{ old('publication_year', $book->publication_year) }}" 
                               placeholder="Enter publication year" 
                               min="1800" max="{{ date('Y') }}" required>
                        @error('publication_year')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="genre">Genre *</label>
                        <select id="genre" name="genre" required>
                            <option value="">Select Genre</option>
                            <option value="Fiction" {{ old('genre', $book->genre) == 'Fiction' ? 'selected' : '' }}>Fiction</option>
                            <option value="Non-Fiction" {{ old('genre', $book->genre) == 'Non-Fiction' ? 'selected' : '' }}>Non-Fiction</option>
                            <option value="Science" {{ old('genre', $book->genre) == 'Science' ? 'selected' : '' }}>Science</option>
                            <option value="History" {{ old('genre', $book->genre) == 'History' ? 'selected' : '' }}>History</option>
                            <option value="Technology" {{ old('genre', $book->genre) == 'Technology' ? 'selected' : '' }}>Technology</option>
                            <option value="Biography" {{ old('genre', $book->genre) == 'Biography' ? 'selected' : '' }}>Biography</option>
                            <option value="Mystery" {{ old('genre', $book->genre) == 'Mystery' ? 'selected' : '' }}>Mystery</option>
                            <option value="Romance" {{ old('genre', $book->genre) == 'Romance' ? 'selected' : '' }}>Romance</option>
                            <option value="Fantasy" {{ old('genre', $book->genre) == 'Fantasy' ? 'selected' : '' }}>Fantasy</option>
                            <option value="Other" {{ old('genre', $book->genre) == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('genre')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="total_copies">Total Copies *</label>
                        <input type="number" id="total_copies" name="total_copies" 
                               value="{{ old('total_copies', $book->total_copies) }}" 
                               placeholder="Enter number of copies" 
                               min="1" required>
                        @error('total_copies')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                        <small class="help-text">Currently {{ $book->available_copies }} copies are available</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" 
                               value="{{ old('location', $book->location) }}" 
                               placeholder="Enter shelf location (e.g., A1-B2)" 
                               maxlength="100">
                        @error('location')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required>
                        <option value="available" {{ old('status', $book->status) == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="unavailable" {{ old('status', $book->status) == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        <option value="maintenance" {{ old('status', $book->status) == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                    </select>
                    @error('status')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" 
                              placeholder="Enter book description (optional)" 
                              rows="4">{{ old('description', $book->description) }}</textarea>
                    @error('description')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Book</button>
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
