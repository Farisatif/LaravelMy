<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function showCourses()
    {
        $courses = Course::all();

        return view('pages.course', compact('courses'));
    }
}
