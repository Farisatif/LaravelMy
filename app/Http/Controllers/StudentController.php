<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function showStudent()
    {
        $students = Student::all();

        return view('pages.student', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'age' => ['required', 'integer', 'between:18,60'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        Student::create($validated);

        return redirect('/student')->with('success', 'Student added successfully.');
    }
}
