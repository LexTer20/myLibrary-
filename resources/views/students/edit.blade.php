<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Edit Student</h1>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
        
        <div class="form-container">
            <form action="{{ route('students.update', $student->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="studentNumber">Student Number *</label>
                    <input type="text" id="studentNumber" name="studentNumber" value="{{ $student->studentNumber }}" required maxlength="12">
                </div>
                
                <div class="form-group">
                    <label for="fname">First Name *</label>
                    <input type="text" id="fname" name="fname" value="{{ $student->fname }}" required maxlength="255">
                </div>
                
                <div class="form-group">
                    <label for="lname">Last Name *</label>
                    <input type="text" id="lname" name="lname" value="{{ $student->lname }}" required maxlength="255">
                </div>
                
                <div class="form-group">
                    <label for="mi">Middle Initial</label>
                    <input type="text" id="mi" name="mi" value="{{ $student->mi }}" maxlength="2">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ $student->email }}" maxlength="150">
                </div>
                
                <div class="form-group">
                    <label for="contactNumber">Contact Number</label>
                    <input type="text" id="contactNumber" name="contactNumber" value="{{ $student->contactNumber }}" maxlength="20">
                </div>
                
                <button type="submit" class="btn">Update Student</button>
                <a href="{{ route('students.index') }}" style="margin-left: 10px; color: #7f8c8d;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>