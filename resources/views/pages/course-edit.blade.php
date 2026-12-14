@extends('layouts.app')

@section('content')

    <div class="card">
        <h2>Edit Course</h2>

        <form method="POST" action="/course/{{ $course->id }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">
            @include('pages.partials.course-form')
            </div>
            <div class="form-actions">
                <button type="submit">Update Course</button>
                <a class="btn btn-secondary" href="/course">Cancel</a>
            </div>
        </form>
    </div>

@endsection
