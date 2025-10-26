@extends('layouts.app')

@section('title', 'Library Management Dashboard')

@section('content')
<div class="header">
    <h1>📚 Library Management System</h1>
    <div class="header-actions">
        <a href="{{ route('books.create') }}" class="btn btn-primary">Add Book</a>
        <a href="{{ route('borrowings.create') }}" class="btn btn-success">New Borrowing</a>
        <a href="{{ route('students.create') }}" class="btn btn-info">Add Student</a>
    </div>
</div>

        <!-- Quick Navigation -->
        <div class="quick-nav">
            <a href="{{ route('books.index') }}" class="nav-item">
                <span class="nav-icon">📚</span>
                <span class="nav-text">Books</span>
            </a>
            <a href="{{ route('borrowings.index') }}" class="nav-item">
                <span class="nav-icon">📖</span>
                <span class="nav-text">Borrowings</span>
            </a>
            <a href="{{ route('students.index') }}" class="nav-item">
                <span class="nav-icon">👥</span>
                <span class="nav-text">Students</span>
            </a>
            <a href="{{ route('borrowings.overdue') }}" class="nav-item {{ $stats['overdue_books'] > 0 ? 'urgent' : '' }}">
                <span class="nav-icon">⚠️</span>
                <span class="nav-text">Overdue</span>
                @if($stats['overdue_books'] > 0)
                    <span class="nav-badge">{{ $stats['overdue_books'] }}</span>
                @endif
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-content">
                    <h3>{{ $stats['total_books'] }}</h3>
                    <p>Total Books</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3>{{ $stats['total_students'] }}</h3>
                    <p>Total Students</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">📖</div>
                <div class="stat-content">
                    <h3>{{ $stats['active_borrowings'] }}</h3>
                    <p>Active Borrowings</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <div class="stat-content">
                    <h3 class="{{ $stats['overdue_books'] > 0 ? 'text-danger' : '' }}">{{ $stats['overdue_books'] }}</h3>
                    <p>Overdue Books</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-content">
                    <h3>{{ $stats['available_books'] }}</h3>
                    <p>Available Books</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                    <h3>{{ $stats['total_borrowings'] }}</h3>
                    <p>Total Borrowings</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="{{ route('books.index') }}" class="action-btn">
                    <div class="action-icon">📚</div>
                    <div class="action-text">
                        <h3>Manage Books</h3>
                        <p>Add, edit, or view books</p>
                    </div>
                </a>
                
                <a href="{{ route('borrowings.index') }}" class="action-btn">
                    <div class="action-icon">📖</div>
                    <div class="action-text">
                        <h3>Borrowing Records</h3>
                        <p>View and manage borrowings</p>
                    </div>
                </a>
                
                <a href="{{ route('students.index') }}" class="action-btn">
                    <div class="action-icon">👥</div>
                    <div class="action-text">
                        <h3>Student Management</h3>
                        <p>Manage student records</p>
                    </div>
                </a>
                
                <a href="{{ route('borrowings.overdue') }}" class="action-btn {{ $stats['overdue_books'] > 0 ? 'urgent' : '' }}">
                    <div class="action-icon">⚠️</div>
                    <div class="action-text">
                        <h3>Overdue Books</h3>
                        <p>{{ $stats['overdue_books'] }} books overdue</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="dashboard-sections">
            <div class="section">
                <h2>Recent Borrowings</h2>
                @if($recent_borrowings->count() > 0)
                    <div class="recent-list">
                        @foreach($recent_borrowings as $borrowing)
                            <div class="recent-item">
                                <div class="item-info">
                                    <strong>{{ $borrowing->student->fname }} {{ $borrowing->student->lname }}</strong>
                                    <span class="item-detail">borrowed</span>
                                    <strong>{{ $borrowing->book->title }}</strong>
                                </div>
                                <div class="item-meta">
                                    <span class="date">{{ $borrowing->borrowed_date->format('M d, Y') }}</span>
                                    <span class="status status-{{ $borrowing->status }}">{{ ucfirst($borrowing->status) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="no-data">No recent borrowings</p>
                @endif
            </div>

            <div class="section">
                <h2>Overdue Books</h2>
                @if($overdue_borrowings->count() > 0)
                    <div class="overdue-list">
                        @foreach($overdue_borrowings as $borrowing)
                            <div class="overdue-item">
                                <div class="item-info">
                                    <strong>{{ $borrowing->student->fname }} {{ $borrowing->student->lname }}</strong>
                                    <span class="item-detail">overdue</span>
                                    <strong>{{ $borrowing->book->title }}</strong>
                                </div>
                                <div class="item-meta">
                                    <span class="overdue-days">{{ $borrowing->daysOverdue() }} days overdue</span>
                                    <span class="due-date">Due: {{ $borrowing->due_date->format('M d, Y') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="no-data">No overdue books</p>
                @endif
            </div>

            <div class="section">
                <h2>Popular Books</h2>
                @if($popular_books->count() > 0)
                    <div class="popular-list">
                        @foreach($popular_books as $book)
                            <div class="popular-item">
                                <div class="item-info">
                                    <strong>{{ $book->title }}</strong>
                                    <span class="item-detail">by {{ $book->author }}</span>
                                </div>
                                <div class="item-meta">
                                    <span class="borrow-count">{{ $book->borrowings_count }} borrowings</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="no-data">No borrowing data available</p>
                @endif
            </div>
        </div>
@endsection
