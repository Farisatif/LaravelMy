@extends('layouts.app')

@section('content')

    <div class="card">
        <h2>{{ $course->name }}</h2>

        <img class="course-img-large" src="{{ $course->image_url }}" alt="{{ $course->name }}">

        <p><strong>Description:</strong> {{ $course->description }}</p>
        <p><strong>Capacity:</strong> {{ $course->capacity }}</p>
        <p><strong>Start Date:</strong> {{ $course->startDate->format('Y-m-d') }}</p>
        <p><strong>End Date:</strong> {{ $course->endDate->format('Y-m-d') }}</p>

        <a class="btn btn-secondary" href="/course/{{ $course->id }}/edit">Edit</a>
        <a class="btn" href="/course">Back to Courses</a>
    </div>

@endsection
