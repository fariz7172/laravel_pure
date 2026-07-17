<?php

namespace App\Http\Controllers;

use App\Models\Blacklist;
use Illuminate\Http\Request;

class BlacklistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blacklists = Blacklist::orderBy('created_date', 'desc')->paginate(10);
        return view('blacklists.index', compact('blacklists'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blacklists.form', ['blacklist' => new Blacklist()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'identity_type' => 'required|in:KTP,SIM,PASSPORT,OTHER',
            'identity_no'   => 'required|string|max:50',
            'visitor_name'  => 'nullable|string|max:200',
            'reason'        => 'required|string|max:500',
            'start_date'    => 'nullable|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
            'remarks'       => 'nullable|string',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['created_by'] = auth()->id() ?? 1;

        // Check if unique constraint might fail
        $existing = Blacklist::where('identity_type', $validated['identity_type'])
                             ->where('identity_no', $validated['identity_no'])
                             ->first();
        if ($existing) {
            return back()->withInput()->with('error', 'Orang dengan identitas tersebut sudah pernah dimasukkan ke dalam daftar blacklist!');
        }

        Blacklist::create($validated);

        return redirect()->route('blacklists.index')->with('success', 'Data blacklist berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blacklist $blacklist)
    {
        return view('blacklists.form', compact('blacklist'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blacklist $blacklist)
    {
        $validated = $request->validate([
            'identity_type' => 'required|in:KTP,SIM,PASSPORT,OTHER',
            'identity_no'   => 'required|string|max:50',
            'visitor_name'  => 'nullable|string|max:200',
            'reason'        => 'required|string|max:500',
            'start_date'    => 'nullable|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
            'remarks'       => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');

        // Check unique constraint excluding self
        $existing = Blacklist::where('identity_type', $validated['identity_type'])
                             ->where('identity_no', $validated['identity_no'])
                             ->where('blacklist_id', '!=', $blacklist->blacklist_id)
                             ->first();
        if ($existing) {
            return back()->withInput()->with('error', 'Orang dengan identitas tersebut sudah pernah dimasukkan ke dalam daftar blacklist!');
        }

        $blacklist->update($validated);

        return redirect()->route('blacklists.index')->with('success', 'Data blacklist berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blacklist $blacklist)
    {
        $blacklist->delete();
        return redirect()->route('blacklists.index')->with('success', 'Data blacklist berhasil dihapus secara permanen.');
    }
}
