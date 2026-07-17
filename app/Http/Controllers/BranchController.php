<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::orderBy('name')->get();
        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        return view('branches.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|string|max:50|unique:tbl_branch,number',
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
        ]);

        Branch::create($validated);
        return redirect()->route('branches.index')->with('success', 'Branch berhasil ditambahkan.');
    }

    public function edit(Branch $branch)
    {
        return view('branches.form', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'number' => 'required|string|max:50|unique:tbl_branch,number,' . $branch->id,
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
        ]);

        $branch->update($validated);
        return redirect()->route('branches.index')->with('success', 'Branch berhasil diperbarui.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'Branch berhasil dihapus.');
    }
}
