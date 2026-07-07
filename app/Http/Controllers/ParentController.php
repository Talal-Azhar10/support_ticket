<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ParentModel;

class ParentController extends Controller
{
    public function index()
    {
        $parents = ParentModel::all();

        return view('parents.index', compact('parents'));
    }

    public function create()
    {
        return view('parents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'parent_name' => 'required|max:100',
            'email'       => 'required|email|unique:parents,email',
            'phone'       => 'required|max:20',
            'address'     => 'nullable',
        ]);

        ParentModel::create($request->all());

        return redirect()->route('parents.index')
                         ->with('success', 'Parent added successfully.');
    }

    public function edit($id)
    {
        $parent = ParentModel::findOrFail($id);

        return view('parents.edit', compact('parent'));
    }

    public function update(Request $request, $id)
    {
        $parent = ParentModel::findOrFail($id);

        $request->validate([
            'parent_name' => 'required|max:100',
            'email'       => 'required|email|unique:parents,email,' . $id,
            'phone'       => 'required|max:20',
            'address'     => 'nullable',
        ]);

        $parent->update($request->all());

        return redirect()->route('parents.index')
                         ->with('success', 'Parent updated successfully.');
    }

    public function destroy($id)
    {
        $parent = ParentModel::findOrFail($id);

        $parent->delete();

        return redirect()->route('parents.index')
                         ->with('success', 'Parent deleted successfully.');
    }
}