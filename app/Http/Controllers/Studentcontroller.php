<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Studentcontroller extends Controller
{
   public static $students = [
        ['id' => 1, 'name' => 'Juan Dela Cruz', 'course' => 'BSIT', 'year' => 2],
        ['id' => 2, 'name' => 'Maria Santos',   'course' => 'BSCS', 'year' => 3],
        ['id' => 3, 'name' => 'Pedro Reyes',    'course' => 'BSIS', 'year' => 1],
    ];

    public function index() {
        return view('students.index', ['students' => self::$students]);
    }

    public function create() {
    return view('students.create');
    }

    public function store(Request $request) {
        $request ->validate([
            'name' => 'required',
            'course' => 'required',
            'year'=> 'required|integer',
        ]);
    
    return redirect()->route('students.index')->with('message', 'Student added!');
    
    }
    public function edit($id) {
        $student = collect(self::$students)->firstWhere('id', (int)$id);
        return view('students.edit', ['student' => $student]);
    }
    public function update(Request $request, $id) {
        $request ->validate([
            'name' => 'required',
            'course' => 'required',
            'year'=> 'required|integer',
        ]);
        return redirect()->route('students.index')->with('message', 'Student updated!');


    }
    public function destroy($id) {
        return redirect()->route('students.index')->with('message', 'Student deleted!');
    }
}



  
