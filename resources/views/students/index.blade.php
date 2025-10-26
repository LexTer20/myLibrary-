@extends('layouts.app')

@section('title', 'Students Management')

@section('content')
<div class="header">
    <h1>👥 Students List</h1>
    <div class="header-actions">
        <a href="{{ route('students.create') }}" class="add-button">Add New Student</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>
        
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif
        
        @if($students->count() > 0)
            <ul class="students-list">
                @foreach($students as $student)
                    <li>
                        <div class="student-info">
                            <span class="student-number">{{ $student->studentNumber }}</span>
                            <span class="student-name">{{ $student->lname }}, {{ $student->fname }} {{ $student->mi }}</span>
                        </div>
                        <div class="student-actions">
                            <a href="{{ route('students.edit', $student) }}" class="btn" style="padding: 8px 15px; font-size: 0.9rem; margin-right: 5px;">Edit</a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 8px 15px; font-size: 0.9rem;" onclick="return confirm('Are you sure you want to delete this student?')">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="no-students">
                <p>No students found. <a href="{{ route('students.create') }}">Add the first student</a></p>
            </div>
        @endif
@endsection