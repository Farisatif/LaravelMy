@extends('layouts.app')

@section('content')

    <div class="card">
        <h2>Edit Student</h2>

        <form method="POST" action="/student/{{ $student->id }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
            @include('pages.partials.student-form')
            </div>
            <div class="form-actions">
                <button type="submit">Update Student</button>
                <a class="btn btn-secondary" href="/student">Cancel</a>
            </div>
        </form>
    </div>

@endsection
