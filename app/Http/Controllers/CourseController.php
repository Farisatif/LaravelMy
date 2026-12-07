<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function showCourses()
    {
        $courses = Course::all();

        return view('pages.course', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:courses,name'],
            'description' => ['required', 'string'],
            'capacity' => ['required', 'integer', 'min:1'],
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
        ]);

        Course::create($validated);

        return redirect('/course')->with('success', 'Course added successfully.');
    }
}
