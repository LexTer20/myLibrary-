<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Add New Student</h1>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
        
        <div class="form-container">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="studentNumber">Student Number *</label>
                    <input type="text" id="studentNumber" name="studentNumber" placeholder="Enter student number" required maxlength="12">
                </div>
                
                <div class="form-group">
                    <label for="fname">First Name *</label>
                    <input type="text" id="fname" name="fname" placeholder="Enter first name" required maxlength="255">
                </div>
                
                <div class="form-group">
                    <label for="lname">Last Name *</label>
                    <input type="text" id="lname" name="lname" placeholder="Enter last name" required maxlength="255">
                </div>
                
                <div class="form-group">
                    <label for="mi">Middle Initial</label>
                    <input type="text" id="mi" name="mi" placeholder="Enter middle initial" maxlength="2">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter email address" maxlength="150">
                </div>
                
                <div class="form-group">
                    <label for="contactNumber">Contact Number</label>
                    <input type="text" id="contactNumber" name="contactNumber" placeholder="Enter contact number" maxlength="20">
                </div>
                
                <button type="submit" class="btn">Save Student</button>
                <a href="{{ route('students.index') }}" style="margin-left: 10px; color: #7f8c8d;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>