<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketCategory;
use App\Models\Department;

class TicketCategoryController extends Controller
{
    // Display all categories
    public function index()
    {
        $categories = TicketCategory::with('department')->get();

        return view('categories.index', compact('categories'));
    }

    // Show create form
    public function create()
    {
        $departments = Department::all();

        return view('categories.create', compact('departments'));
    }

    // Save category
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|max:100',
            'department_id' => 'required'
        ]);

        TicketCategory::create([
            'category_name' => $request->category_name,
            'department_id' => $request->department_id
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Category Added Successfully');
    }
    // Show edit form
public function edit($id)
{
    $category = TicketCategory::findOrFail($id);
    $departments = Department::all();

    return view('categories.edit', compact('category', 'departments'));
}

// Update category
public function update(Request $request, $id)
{
    $request->validate([
        'category_name' => 'required|max:100',
        'department_id' => 'required'
    ]);

    $category = TicketCategory::findOrFail($id);

    $category->update([
        'category_name' => $request->category_name,
        'department_id' => $request->department_id
    ]);

    return redirect()->route('categories.index')
                     ->with('success', 'Category Updated Successfully');
}

// Delete category
public function destroy($id)
{
    $category = TicketCategory::findOrFail($id);

    $category->delete();

    return redirect()->route('categories.index')
                     ->with('success', 'Category Deleted Successfully');
}
}