<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    // Display all departments
    public function index()
    {
        $departments = Department::all();

        return view('departments.index', compact('departments'));
    }

    // Show create form
    public function create()
    {
        return view('departments.create');
    }

    // Store department
    public function store(Request $request)
    {
        $request->validate([
            'department_name' => 'required|unique:departments,department_name|max:100'
        ]);

        Department::create([
            'department_name' => $request->department_name
        ]);

        return redirect()->route('departments.index')
                         ->with('success', 'Department Added Successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $department = Department::findOrFail($id);

        return view('departments.edit', compact('department'));
    }

    // Update department
    public function update(Request $request, $id)
    {
        $request->validate([
            'department_name' => 'required|max:100|unique:departments,department_name,' . $id
        ]);

        $department = Department::findOrFail($id);

        $department->update([
            'department_name' => $request->department_name
        ]);

        return redirect()->route('departments.index')
                         ->with('success', 'Department Updated Successfully');
    }

    // Delete department
    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        $department->delete();

        return redirect()->route('departments.index')
                         ->with('success', 'Department Deleted Successfully');
    }
}