<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; // ✅ Model name should start with a capital letter

class StudentController extends Controller
{
    public function index()
    {
        // Get all students in descending order by creation date
        $students = Student::latest()->get();

        // Pass to the dashboard view
        return view('dashboard', compact('students'));
    }

    public function store(Request $request)
    {
        // Validate the request input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students,email', // ✅ specify column name for clarity
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
        ]);

        // Create a new student record
        Student::create($validated);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Student created successfully!');
    }

    public function destroy($id)
    {
        // Find the student by ID
        $student = Student::findOrFail($id);

        // Delete the student
        $student->delete();

        // Redirect back with success message
        return redirect()->back()->with('success', 'Student deleted successfully!');
    }
}

