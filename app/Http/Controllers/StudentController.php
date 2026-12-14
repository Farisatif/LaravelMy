<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function showStudent(Request $request)
    {
        $search = $request->query('search');

        $students = Student::query()
            ->when($search, function ($query) use ($search) {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('pages.student', compact('students', 'search'));
    }

    public function store(Request $request)
    {
        Student::create($this->validateStudent($request));

        return redirect('/student')->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        return view('pages.student-show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('pages.student-edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $student->update($this->validateStudent($request, $student));

        return redirect('/student')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect('/student')->with('success', 'Student deleted successfully.');
    }

    private function validateStudent(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'min:3', 'max:50'],
            'email' => ['required', 'email', 'max:255',
                Rule::unique('students', 'email')->ignore($student?->id)],
            'age' => ['required', 'integer', 'between:18,60'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
        ], [
            'full_name.required' => 'Full name is required.',
            'full_name.min' => 'Full name must be at least 3 characters.',
            'full_name.max' => 'Full name must not exceed 50 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'A student with this email already exists.',
            'age.required' => 'Age is required.',
            'age.integer' => 'Age must be a whole number.',
            'age.between' => 'Age must be between 18 and 60.',
            'phone.regex' => 'Phone may only contain digits, spaces and + - ( ).',
        ]);
    }
}
