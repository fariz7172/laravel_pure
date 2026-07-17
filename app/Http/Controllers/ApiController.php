<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Api;

class ApiController extends Controller
{
    public function index()
    {
        $apis = Api::all();
        return view('apis.index', compact('apis'));
    }

    public function create()
    {
        return view('apis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:100',
            'desc' => 'nullable|string|max:255',
        ]);

        Api::create($request->all());

        return redirect()->route('apis.index')->with('success', 'API berhasil ditambahkan.');
    }

    public function edit(Api $api)
    {
        return view('apis.edit', compact('api'));
    }

    public function update(Request $request, Api $api)
    {
        $request->validate([
            'name' => 'nullable|string|max:100',
            'desc' => 'nullable|string|max:255',
        ]);

        $api->update($request->all());

        return redirect()->route('apis.index')->with('success', 'API berhasil diperbarui.');
    }

    public function destroy(Api $api)
    {
        $api->delete();

        return redirect()->route('apis.index')->with('success', 'API berhasil dihapus.');
    }
}
