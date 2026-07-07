<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Department;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with('department')->get();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        $departments = Department::all();

        return view('staff.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_name'   => 'required|max:100',
            'email'        => 'required|email|unique:staff,email',
            'phone'        => 'required|max:20',
            'department_id'=> 'required|exists:departments,id',
            'designation'  => 'required|max:100',
        ]);

        Staff::create($request->all());

        return redirect()->route('staff.index')
                         ->with('success', 'Staff added successfully.');
    }

    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        $departments = Department::all();

        return view('staff.edit', compact('staff', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        $request->validate([
            'staff_name'   => 'required|max:100',
            'email'        => 'required|email|unique:staff,email,' . $id,
            'phone'        => 'required|max:20',
            'department_id'=> 'required|exists:departments,id',
            'designation'  => 'required|max:100',
        ]);

        $staff->update($request->all());

        return redirect()->route('staff.index')
                         ->with('success', 'Staff updated successfully.');
    }

    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);

        $staff->delete();

        return redirect()->route('staff.index')
                         ->with('success', 'Staff deleted successfully.');
    }
}