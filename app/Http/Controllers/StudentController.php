<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Show all students
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // Show form to create a student
    public function create()
    {
        return view('students.create');
    }

    // Show a specific student
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Save new student
    public function store(Request $request)
    {
        $request->validate([
            'studentNumber' => 'required|string|max:12|unique:students,studentNumber',
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'mi' => 'nullable|string|max:2',
            'email' => 'nullable|email|max:150',
            'contactNumber' => 'nullable|string|max:20',
        ]);

        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    // Show form to edit a student
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update student
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'studentNumber' => 'required|string|max:12|unique:students,studentNumber,' . $student->id,
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'mi' => 'nullable|string|max:2',
            'email' => 'nullable|email|max:150',
            'contactNumber' => 'nullable|string|max:20',
        ]);

        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
} 