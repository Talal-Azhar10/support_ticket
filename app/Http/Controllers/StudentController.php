<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Display all students
public function index()
{
    $students = Student::all();

    return view('students.index', compact('students'));
}

    // Show create form
    public function create()
    {
        return view('students.create');
    }

    // Store student
public function store(Request $request)
{
    try {

        Student::create([
            'parent_id' => 1,
            'student_name' => $request->student_name,
            'class' => $request->class,
            'section' => $request->section,
            'roll_no' => $request->roll_no,
        ]);

        dd("Student Saved!");

    } catch (\Exception $e) {

        dd($e->getMessage());

    }
}

    // Show edit form
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }

    // Update student
    public function update(Request $request, $id)
    {
        $request->validate([
            'student_name' => 'required|max:100',
            'class' => 'required|max:50',
            'section' => 'required|max:20',
            'parent_name' => 'required|max:100',
            'parent_email' => 'required|email',
            'parent_phone' => 'required|max:20',
        ]);

        $student = Student::findOrFail($id);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success','Student Updated Successfully');
    }

    // Delete student
    public function destroy($id)
    {
        Student::destroy($id);

        return redirect()->route('students.index')
                         ->with('success','Student Deleted Successfully');
    }
}