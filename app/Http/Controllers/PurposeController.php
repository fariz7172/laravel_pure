<?php

namespace App\Http\Controllers;

use App\Models\Purpose;
use Illuminate\Http\Request;

class PurposeController extends Controller
{
    public function index()
    {
        $purposes = Purpose::orderBy('purpose_name')->get();
        return view('purposes.index', compact('purposes'));
    }

    public function create()
    {
        return view('purposes.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purpose_name' => 'required|string|max:100',
            'description'  => 'nullable|string|max:255',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        Purpose::create($validated);

        return redirect()->route('purposes.index')
                         ->with('success', 'Tujuan kunjungan berhasil ditambahkan.');
    }

    public function edit(Purpose $purpose)
    {
        return view('purposes.form', compact('purpose'));
    }

    public function update(Request $request, Purpose $purpose)
    {
        $validated = $request->validate([
            'purpose_name' => 'required|string|max:100',
            'description'  => 'nullable|string|max:255',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $purpose->update($validated);

        return redirect()->route('purposes.index')
                         ->with('success', 'Tujuan kunjungan berhasil diperbarui.');
    }

    public function destroy(Purpose $purpose)
    {
        $purpose->delete();
        return redirect()->route('purposes.index')
                         ->with('success', 'Tujuan kunjungan berhasil dihapus.');
    }
}
