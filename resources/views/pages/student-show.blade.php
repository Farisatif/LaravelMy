@extends('layouts.app')

@section('content')

    <div class="card detail">
        <h2>{{ $student->full_name }}</h2>

        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Age:</strong> {{ $student->age }}</p>
        <p><strong>Phone:</strong> {{ $student->phone ?? '-' }}</p>
        <p><strong>Created At:</strong> {{ $student->created_at }}</p>
        <p><strong>Updated At:</strong> {{ $student->updated_at }}</p>

        <div class="form-actions">
            <a class="btn btn-secondary" href="/student/{{ $student->id }}/edit">Edit</a>
            <a class="btn" href="/student">Back to Students</a>
        </div>
    </div>

@endsection
