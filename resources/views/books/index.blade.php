@extends('layouts.app')

@section('title', 'Library Books Management')

@section('content')
<div class="header">
    <h1>📚 Library Books</h1>
    <div class="header-actions">
        <a href="{{ route('books.create') }}" class="add-button">Add New Book</a>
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

        <!-- Search and Filter -->
        <div class="search-filter">
            <form method="GET" action="{{ route('books.index') }}" class="search-form">
                <input type="text" name="search" placeholder="Search books by title, author, or ISBN..." 
                       value="{{ request('search') }}" class="search-input">
                <select name="genre" class="filter-select">
                    <option value="">All Genres</option>
                    <option value="Fiction" {{ request('genre') == 'Fiction' ? 'selected' : '' }}>Fiction</option>
                    <option value="Non-Fiction" {{ request('genre') == 'Non-Fiction' ? 'selected' : '' }}>Non-Fiction</option>
                    <option value="Science" {{ request('genre') == 'Science' ? 'selected' : '' }}>Science</option>
                    <option value="History" {{ request('genre') == 'History' ? 'selected' : '' }}>History</option>
                    <option value="Technology" {{ request('genre') == 'Technology' ? 'selected' : '' }}>Technology</option>
                </select>
                <button type="submit" class="btn btn-search">Search</button>
            </form>
        </div>

        @if($books->count() > 0)
            <div class="books-grid">
                @foreach($books as $book)
                    <div class="book-card">
                        <div class="book-header">
                            <h3 class="book-title">{{ $book->title }}</h3>
                            <span class="book-status status-{{ $book->status }}">{{ ucfirst($book->status) }}</span>
                        </div>
                        
                        <div class="book-details">
                            <p class="book-author"><strong>Author:</strong> {{ $book->author }}</p>
                            <p class="book-isbn"><strong>ISBN:</strong> {{ $book->isbn }}</p>
                            <p class="book-year"><strong>Year:</strong> {{ $book->publication_year }}</p>
                            <p class="book-genre"><strong>Genre:</strong> {{ $book->genre }}</p>
                            <p class="book-copies">
                                <strong>Copies:</strong> 
                                <span class="available">{{ $book->available_copies }}</span> / {{ $book->total_copies }} available
                            </p>
                            @if($book->location)
                                <p class="book-location"><strong>Location:</strong> {{ $book->location }}</p>
                            @endif
                        </div>

                        @if($book->description)
                            <div class="book-description">
                                <p>{{ Str::limit($book->description, 100) }}</p>
                            </div>
                        @endif

                        <div class="book-actions">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-info">View</a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Are you sure you want to delete this book?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $books->links() }}
            </div>
        @else
            <div class="no-books">
                <div class="no-books-icon">📚</div>
                <h3>No books found</h3>
                <p>Start building your library by adding the first book!</p>
                <a href="{{ route('books.create') }}" class="add-button">Add First Book</a>
            </div>
        @endif
@endsection
