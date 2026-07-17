<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceGroup;
use App\Models\DeviceGate;
use App\Models\Company;

class DeviceGroupController extends Controller
{
    public function index()
    {
        $groups = DeviceGroup::with(['deviceGates', 'companies'])->get();
        return view('device_groups.index', compact('groups'));
    }

    public function create()
    {
        // Hanya tampilkan gate yang belum terhubung ke grup mana pun (groupid = 0 atau null)
        $gates = DeviceGate::where('groupid', 0)->orWhereNull('groupid')->get();
        $companies = Company::where('is_active', true)->get();
        return view('device_groups.create', compact('gates', 'companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'number' => 'nullable|string|max:11',
            'name' => 'nullable|string|max:30',
            'description' => 'nullable|string|max:1000',
            'companies' => 'nullable|array',
            'device_gates' => 'nullable|array',
        ]);

        $group = DeviceGroup::create($request->except(['companies', 'device_gates']));

        if ($request->has('companies')) {
            $group->companies()->sync($request->companies);
        }

        if ($request->has('device_gates')) {
            DeviceGate::whereIn('id', $request->device_gates)->update(['groupid' => $group->id]);
        }

        return redirect()->route('device_groups.index')->with('success', 'Device Group berhasil ditambahkan.');
    }

    public function edit(DeviceGroup $device_group)
    {
        // Hanya tampilkan gate yang belum terhubung ATAU gate yang memang sudah terhubung ke grup ini
        $gates = DeviceGate::where('groupid', 0)
            ->orWhereNull('groupid')
            ->orWhere('groupid', $device_group->id)
            ->get();
            
        $companies = Company::where('is_active', true)->get();
        $selectedGates = $device_group->deviceGates->pluck('id')->toArray();
        $selectedCompanies = $device_group->companies->pluck('company_id')->toArray();
        return view('device_groups.edit', compact('device_group', 'gates', 'companies', 'selectedGates', 'selectedCompanies'));
    }

    public function update(Request $request, DeviceGroup $device_group)
    {
        $request->validate([
            'number' => 'nullable|string|max:11',
            'name' => 'nullable|string|max:30',
            'description' => 'nullable|string|max:1000',
            'companies' => 'nullable|array',
            'device_gates' => 'nullable|array',
        ]);

        $device_group->update($request->except(['companies', 'device_gates']));

        if ($request->has('companies')) {
            $device_group->companies()->sync($request->companies);
        } else {
            $device_group->companies()->sync([]);
        }

        DeviceGate::where('groupid', $device_group->id)->update(['groupid' => 0]);
        if ($request->has('device_gates')) {
            DeviceGate::whereIn('id', $request->device_gates)->update(['groupid' => $device_group->id]);
        }

        return redirect()->route('device_groups.index')->with('success', 'Device Group berhasil diperbarui.');
    }

    public function destroy(DeviceGroup $device_group)
    {
        $device_group->companies()->sync([]);
        DeviceGate::where('groupid', $device_group->id)->update(['groupid' => 0]);
        $device_group->delete();

        return redirect()->route('device_groups.index')->with('success', 'Device Group berhasil dihapus.');
    }
}
