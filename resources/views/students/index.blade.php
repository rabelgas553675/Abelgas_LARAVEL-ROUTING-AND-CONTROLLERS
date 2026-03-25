@extends('layouts.app')

@section('content')

<h3>List of Students</h3>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Year</th>
        <th>Action</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student['id'] }}</td>
        <td>{{ $student['name'] }}</td>
        <td>{{ $student['course'] }}</td>
        <td>{{ $student['year'] }}</td>
        <td>
            <a href="{{ route('students.edit', $student['id']) }}">Edit</a>

            {{-- DELETE form with method spoofing --}}
            <form action="{{ route('students.destroy', $student['id']) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this student?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection


