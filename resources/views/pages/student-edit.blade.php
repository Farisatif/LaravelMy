@extends('layouts.app')

@section('content')

    <div class="card">
        <h2>Edit Student</h2>

        <form method="POST" action="/student/{{ $student->id }}">
            @csrf
            @method('PUT')
            @include('pages.partials.student-form')
            <button type="submit">Update Student</button>
            <a class="btn btn-secondary" href="/student">Cancel</a>
        </form>
    </div>

@endsection
