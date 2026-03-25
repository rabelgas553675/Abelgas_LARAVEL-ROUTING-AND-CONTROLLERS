@extends('layouts.app')

@section('content')

<h3>Edit Student</h3>

{{-- PUT method spoofing: HTML forms only support GET and POST,
     so we add @method('PUT') to tell Laravel to treat this as PUT --}}
<form action="{{ route('students.update', $student['id']) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ old('name', $student['name']) }}"><br>

    <label>Course:</label><br>
    <input type="text" name="course" value="{{ old('course', $student['course']) }}"><br>

    <label>Year:</label><br>
    <select name="year">
        @for($i = 1; $i <= 4; $i++)
            <option value="{{ $i }}" {{ $student['year'] == $i ? 'selected' : '' }}>
                {{ $i }}
            </option>
        @endfor
    </select><br><br>

    <button type="submit">Update Student</button>
    <a href="{{ route('students.index') }}">Cancel</a>
</form>

@if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@endsection
