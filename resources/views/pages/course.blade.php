@extends('layouts.app')

@section('content')

    <h2>Course Page</h2>
    <p>Courses Information</p>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h3>Add Course</h3>

    <form method="POST" action="/course">
        @csrf

        <div>
            <label for="name">Course Name</label>
            <input type="text" id="name" name="name" maxlength="255" value="{{ old('name') }}" required>
            @error('name')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="description">Description</label>
            <input type="text" id="description" name="description" value="{{ old('description') }}" required>
            @error('description')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="capacity">Capacity</label>
            <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity') }}" required>
            @error('capacity')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="startDate">Start Date</label>
            <input type="date" id="startDate" name="startDate" value="{{ old('startDate') }}" required>
            @error('startDate')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="endDate">End Date</label>
            <input type="date" id="endDate" name="endDate" value="{{ old('endDate') }}" required>
            @error('endDate')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Add Course</button>
    </form>

    <h3>Our Courses:</h3>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Capacity</th>
                <th>Start Date</th>
                <th>End Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->description }}</td>
                    <td>{{ $c->capacity }}</td>
                    <td>{{ $c->startDate }}</td>
                    <td>{{ $c->endDate }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No courses yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
