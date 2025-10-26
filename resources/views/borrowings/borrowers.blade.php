@extends('layouts.app')

@section('title', 'Active Borrowers - Library Management')

@section('content')
<div class="header">
    <h1>👥 Active Borrowers</h1>
    <div class="header-actions">
        <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Back to Borrowings</a>
        <a href="{{ route('borrowings.create') }}" class="add-button">New Borrowing</a>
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

        @if($borrowers->count() > 0)
            <div class="borrowers-table">
                <table>
                    <thead>
                        <tr>
                            <th>Student Information</th>
                            <th>Active Borrowings</th>
                            <th>Books Currently Borrowed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowers as $borrower)
                            <tr>
                                <td>
                                    <div class="student-info">
                                        <strong>{{ $borrower->fname }} {{ $borrower->mi }} {{ $borrower->lname }}</strong>
                                        <span class="student-number">{{ $borrower->studentNumber }}</span>
                                        @if($borrower->email)
                                            <span class="student-email">{{ $borrower->email }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="borrowing-count">
                                        <span class="count-badge">{{ $borrower->active_borrowings_count }}</span>
                                        <span class="count-label">book(s)</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="borrowed-books">
                                        @foreach($borrower->borrowings as $borrowing)
                                            <div class="book-item {{ $borrowing->isOverdue() ? 'overdue-book' : '' }}">
                                                <div class="book-title">{{ $borrowing->book->title }}</div>
                                                <div class="book-details">
                                                    <span class="due-date {{ $borrowing->isOverdue() ? 'overdue' : '' }}">
                                                        Due: {{ $borrowing->due_date->format('M d, Y') }}
                                                        @if($borrowing->isOverdue())
                                                            ({{ $borrowing->daysOverdue() }} days overdue)
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('students.show', $borrower) }}" class="btn btn-info btn-sm">View Profile</a>
                                        <a href="{{ route('borrowings.create') }}?student={{ $borrower->id }}" class="btn btn-success btn-sm">New Borrowing</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                {{ $borrowers->links() }}
            </div>
        @else
            <div class="no-borrowers">
                <div class="no-borrowers-icon">📚</div>
                <h3>No active borrowers found</h3>
                <p>There are currently no students with active book borrowings.</p>
                <a href="{{ route('borrowings.create') }}" class="add-button">Create First Borrowing</a>
            </div>
        @endif
@endsection

@push('styles')
<style>
        .borrowers-table table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .borrowers-table th,
        .borrowers-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        .borrowers-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }

        .student-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .student-number {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
        }

        .student-email {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .borrowing-count {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .count-badge {
            background-color: #007bff;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .count-label {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .borrowed-books {
            max-width: 300px;
        }

        .book-item {
            padding: 8px;
            margin-bottom: 8px;
            background-color: #f8f9fa;
            border-radius: 4px;
            border-left: 3px solid #007bff;
        }

        .book-item.overdue-book {
            background-color: #fff5f5;
            border-left-color: #dc3545;
        }

        .book-title {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 4px;
            color: #495057;
        }

        .book-details {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .due-date.overdue {
            color: #dc3545;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .action-buttons .btn {
            padding: 6px 12px;
            font-size: 0.85rem;
            text-align: center;
        }

        .no-borrowers {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .no-borrowers-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        .no-borrowers h3 {
            margin-bottom: 10px;
            color: #495057;
        }

        .no-borrowers p {
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .borrowers-table table {
                font-size: 0.9rem;
            }
            
            .borrowers-table th,
            .borrowers-table td {
                padding: 10px 8px;
            }
            
            .borrowed-books {
                max-width: 200px;
            }
            
            .action-buttons {
                flex-direction: row;
                flex-wrap: wrap;
            }
        }
    </style>
@endpush
