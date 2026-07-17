<?php

namespace App\Http\Controllers;

use App\Models\VisitorCard;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitorCardController extends Controller
{
    public function index()
    {
        $cards = VisitorCard::orderBy('card_number')->get();
        return view('visitor_cards.index', compact('cards'));
    }

    public function create()
    {
        return view('visitor_cards.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'card_number' => 'required|string|max:50|unique:tbl_visitor_card,card_number',
            'rfid_code'   => 'nullable|string|max:100',
            'status'      => ['required', Rule::in(['AVAILABLE', 'IN_USE', 'LOST'])],
        ]);

        VisitorCard::create($validated);

        return redirect()->route('visitor_cards.index')
                         ->with('success', 'Kartu visitor berhasil ditambahkan.');
    }

    public function edit(VisitorCard $visitorCard)
    {
        return view('visitor_cards.form', compact('visitorCard'));
    }

    public function update(Request $request, VisitorCard $visitorCard)
    {
        $validated = $request->validate([
            'card_number' => 'required|string|max:50|unique:tbl_visitor_card,card_number,' . $visitorCard->card_id . ',card_id',
            'rfid_code'   => 'nullable|string|max:100',
            'status'      => ['required', Rule::in(['AVAILABLE', 'IN_USE', 'LOST'])],
        ]);

        $visitorCard->update($validated);

        return redirect()->route('visitor_cards.index')
                         ->with('success', 'Kartu visitor berhasil diperbarui.');
    }

    public function destroy(VisitorCard $visitorCard)
    {
        $visitorCard->delete();
        return redirect()->route('visitor_cards.index')
                         ->with('success', 'Kartu visitor berhasil dihapus.');
    }
}
