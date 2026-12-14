@extends('layouts.app')

@section('content')

    <div class="card">
        <h2>Course Page</h2>
        <p class="subtitle">Courses Information</p>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <h3>Add Course</h3>

        <form method="POST" action="/course" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
            @include('pages.partials.course-form')
            </div>
            <div class="form-actions"><button type="submit">Add Course</button></div>
        </form>
    </div>

    <div class="card">
        <h3>Our Courses:</h3>

        <form method="GET" action="/course" class="search-form">
            <input type="search" name="search" placeholder="Search courses by name or description..."
                   value="{{ $search ?? '' }}">
            <button type="submit">Search</button>
            @if (!empty($search))
                <a class="btn btn-secondary" href="/course">Clear</a>
            @endif
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Capacity</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $c)
                    <tr>
                        <td data-label="ID">{{ $c->id }}</td>
                        <td data-label="Image"><img class="course-img" src="{{ $c->image_url }}" alt="{{ $c->name }}"></td>
                        <td data-label="Name">{{ $c->name }}</td>
                        <td data-label="Description">{{ $c->description }}</td>
                        <td data-label="Capacity">{{ $c->capacity }}</td>
                        <td data-label="Start Date">{{ $c->startDate->format('Y-m-d') }}</td>
                        <td data-label="End Date">{{ $c->endDate->format('Y-m-d') }}</td>
                        <td class="actions">
                            <a class="btn btn-small" href="/course/{{ $c->id }}">View</a>
                            <a class="btn btn-small btn-secondary" href="/course/{{ $c->id }}/edit">Edit</a>
                            <form method="POST" action="/course/{{ $c->id }}"
                                  onsubmit="return confirm('Delete this course?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger btn-small">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="8">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
