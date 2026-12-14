@extends('layouts.app')

@section('content')

    <div class="card">
        <h2>Student Page</h2>
        <p class="subtitle">Students Information</p>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <h3>Add Student</h3>

        <form method="POST" action="/student">
            @csrf
            <div class="form-grid">
            @include('pages.partials.student-form')
            </div>
            <div class="form-actions"><button type="submit">Add Student</button></div>
        </form>
    </div>

    <div class="card">
        <h3>Students List</h3>

        <form method="GET" action="/student" class="search-form">
            <input type="search" name="search" placeholder="Search students by name, email or phone..."
                   value="{{ $search ?? '' }}">
            <button type="submit">Search</button>
            @if (!empty($search))
                <a class="btn btn-secondary" href="/student">Clear</a>
            @endif
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td data-label="ID">{{ $student->id }}</td>
                        <td data-label="Full Name">{{ $student->full_name }}</td>
                        <td data-label="Email">{{ $student->email }}</td>
                        <td data-label="Age">{{ $student->age }}</td>
                        <td data-label="Phone">{{ $student->phone }}</td>
                        <td class="actions">
                            <a class="btn btn-small" href="/student/{{ $student->id }}">View</a>
                            <a class="btn btn-small btn-secondary" href="/student/{{ $student->id }}/edit">Edit</a>
                            <form method="POST" action="/student/{{ $student->id }}"
                                  onsubmit="return confirm('Delete this student?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger btn-small">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="6">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
