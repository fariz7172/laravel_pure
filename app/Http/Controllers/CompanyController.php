<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::orderBy('company_name')->get();
        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_code' => 'required|string|max:20|unique:tbl_company,company_code',
            'company_name' => 'required|string|max:200',
            'address'      => 'nullable|string|max:500',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:100',
            'website'      => 'nullable|string|max:150',
            'pic_name'     => 'nullable|string|max:100',
            'pic_phone'    => 'nullable|string|max:30',
            'logo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        Company::create($validated);

        return redirect()->route('companies.index')
                         ->with('success', 'Perusahaan berhasil ditambahkan.');
    }

    public function edit(Company $company)
    {
        return view('companies.form', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'company_code' => 'required|string|max:20|unique:tbl_company,company_code,' . $company->company_id . ',company_id',
            'company_name' => 'required|string|max:200',
            'address'      => 'nullable|string|max:500',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:100',
            'website'      => 'nullable|string|max:150',
            'pic_name'     => 'nullable|string|max:100',
            'pic_phone'    => 'nullable|string|max:30',
            'logo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('companies', 'public');
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $company->update($validated);

        return redirect()->route('companies.index')
                         ->with('success', 'Data perusahaan berhasil diperbarui.');
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return redirect()->route('companies.index')
                         ->with('success', 'Perusahaan berhasil dihapus.');
    }
}
