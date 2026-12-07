@extends('layouts.app')

@section('content')

    <h2>Student Page</h2>
    <p>Students Information</p>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h3>Add Student</h3>

    <form method="POST" action="/student">
        @csrf

        <div>
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" maxlength="50" value="{{ old('full_name') }}" required>
            @error('full_name')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="255" value="{{ old('email') }}" required>
            @error('email')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="age">Age</label>
            <input type="number" id="age" name="age" min="18" max="60" value="{{ old('age') }}" required>
            @error('age')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
            @error('phone')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Add Student</button>
    </form>

    <h3>Students List</h3>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Phone</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->full_name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->age }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->created_at }}</td>
                    <td>{{ $student->updated_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No students yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
