<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function showCourses(Request $request)
    {
        $search = $request->query('search');

        $courses = Course::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('pages.course', compact('courses', 'search'));
    }

    public function store(Request $request)
    {
        $this->rejectBrokenUpload($request);
        $validated = $this->validateCourse($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($validated);

        return redirect('/course')->with('success', 'Course added successfully.');
    }

    public function show(Course $course)
    {
        return view('pages.course-show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('pages.course-edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->rejectBrokenUpload($request);
        $validated = $this->validateCourse($request, $course);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('courses', 'public');

            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
        } else {
            unset($validated['image']);
        }

        $course->update($validated);

        return redirect('/course')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();

        return redirect('/course')->with('success', 'Course deleted successfully.');
    }

    /**
     * Stream the uploaded course image.
     *
     * Serving through the app (instead of /storage/...) means the image
     * displays without needing the `storage:link` symlink or a correct
     * APP_URL, which is exactly what silently broke it before.
     */
    public function image(Course $course)
    {
        abort_unless($course->image && Storage::disk('public')->exists($course->image), 404);

        return Storage::disk('public')->response($course->image);
    }

    /**
     * A file the server rejected (e.g. larger than PHP's upload limit)
     * must fail loudly. Without this, hasFile() is false, the nullable
     * rule passes, and the course saves silently with no image.
     */
    private function rejectBrokenUpload(Request $request): void
    {
        $file = $request->files->get('image');

        if ($file && ! $file->isValid() && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'image' => 'The image could not be uploaded (it may be larger than the server allows). Please choose a smaller image.',
            ]);
        }
    }

    private function validateCourse(Request $request, ?Course $course = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255',
                Rule::unique('courses', 'name')->ignore($course?->id)],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
        ], [
            'name.required' => 'Course name is required.',
            'name.unique' => 'A course with this name already exists.',
            'description.required' => 'Course description is required.',
            'description.min' => 'Description must be at least 10 characters.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'Image must be a file of type: jpg, jpeg, png, gif, webp.',
            'image.max' => 'Image must not be larger than 5 MB.',
            'capacity.required' => 'Capacity is required.',
            'capacity.integer' => 'Capacity must be a whole number.',
            'capacity.min' => 'Capacity must be at least 1.',
            'startDate.required' => 'Start date is required.',
            'startDate.date' => 'Start date must be a valid date.',
            'endDate.required' => 'End date is required.',
            'endDate.date' => 'End date must be a valid date.',
            'endDate.after_or_equal' => 'End date must be on or after the start date.',
        ]);
    }
}
