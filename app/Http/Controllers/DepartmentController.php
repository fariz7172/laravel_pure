<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::orderBy('name')->get();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|string|max:50|unique:tbl_department,number',
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
        ]);

        Department::create($validated);
        return redirect()->route('departments.index')->with('success', 'Department berhasil ditambahkan.');
    }

    public function edit(Department $department)
    {
        return view('departments.form', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'number' => 'required|string|max:50|unique:tbl_department,number,' . $department->id,
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
        ]);

        $department->update($validated);
        return redirect()->route('departments.index')->with('success', 'Department berhasil diperbarui.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department berhasil dihapus.');
    }
}
