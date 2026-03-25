<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Module</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        input, select { margin: 5px 0; padding: 5px; width: 250px; }
        .msg { color: green; }
        a { margin-right: 5px; }
    </style>
</head>
<body>

    <h2>Student Module</h2>
    <a href="{{ route('students.index') }}">View Students</a> |
    <a href="{{ route('students.create') }}">Add Student</a>
    <hr>

    @if(session('message'))
        <p class="msg">{{ session('message') }}</p>
    @endif

    @yield('content')

</body>
</html>
