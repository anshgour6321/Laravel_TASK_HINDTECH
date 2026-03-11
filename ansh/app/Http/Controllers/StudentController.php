<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class StudentController extends Controller
{

public function index()
{
    $students = Student::all();
    return view('students.index', compact('students'));
}

public function create()
{
    return view('students.create');
}

public function store(Request $request)
{
     dd($request->file('profile_pic')); 
    $data = $request->all();

    if($request->hasFile('profile_pic')){
        $image = $request->file('profile_pic')->store('students','public');
        $data['profile_pic'] = $image;
    }

    Student::create($data);

    return redirect()->route('students.index');
}

public function edit(Student $student)
{
    return view('students.edit', compact('student'));
}

public function update(Request $request, Student $student)
{
    $data = $request->all();

    if($request->hasFile('profile_pic')){
        $image = $request->file('profile_pic')->store('students','public');
        $data['profile_pic'] = $image;
    }

    $student->update($data);

    return redirect()->route('students.index');
}

public function destroy(Student $student)
{
    $student->delete();
    return redirect()->route('students.index');
}

}