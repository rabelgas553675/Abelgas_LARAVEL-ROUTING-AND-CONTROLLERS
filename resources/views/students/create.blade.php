@extends('layouts.app')

@section('content')

<h3>Add New Student</h3>

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ old('name') }}"><br>

    <label>Course:</label><br>
    <input type="text" name="course" value="{{ old('course') }}"><br>

    <label>Year:</label><br>
    <select name="year">
        <option value="">-- Select Year --</option>
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
    </select><br><br>

    <button type="submit">Save Student</button>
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
