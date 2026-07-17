<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceGate;

class DeviceGateController extends Controller
{
    public function index()
    {
        $gates = DeviceGate::all();
        return view('device_gates.index', compact('gates'));
    }

    public function create()
    {
        return view('device_gates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'number' => 'nullable|integer',
            'flagstatus' => 'nullable|integer',
            'type' => 'nullable|integer',
            'sn' => 'nullable|string|max:15',
            'ip' => 'nullable|string|max:20',
            'nodeid' => 'nullable|integer',
            'description' => 'nullable|string|max:500',
            'groupid' => 'nullable|integer',
            'stat' => 'nullable|integer',
            'Lift1' => 'nullable|integer|min:0',
            'Lift2' => 'nullable|integer|min:0',
            'Lift3' => 'nullable|integer|min:0',
            'Lift4' => 'nullable|integer|min:0',
            'locationid' => 'nullable|integer',
        ]);

        DeviceGate::create($request->all());

        return redirect()->route('device_gates.index')->with('success', 'Device Gate berhasil ditambahkan.');
    }

    public function edit(DeviceGate $device_gate)
    {
        return view('device_gates.edit', compact('device_gate'));
    }

    public function update(Request $request, DeviceGate $device_gate)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'number' => 'nullable|integer',
            'flagstatus' => 'nullable|integer',
            'type' => 'nullable|integer',
            'sn' => 'nullable|string|max:15',
            'ip' => 'nullable|string|max:20',
            'nodeid' => 'nullable|integer',
            'description' => 'nullable|string|max:500',
            'groupid' => 'nullable|integer',
            'stat' => 'nullable|integer',
            'Lift1' => 'nullable|integer|min:0',
            'Lift2' => 'nullable|integer|min:0',
            'Lift3' => 'nullable|integer|min:0',
            'Lift4' => 'nullable|integer|min:0',
            'locationid' => 'nullable|integer',
        ]);

        $device_gate->update($request->all());

        return redirect()->route('device_gates.index')->with('success', 'Device Gate berhasil diperbarui.');
    }

    public function destroy(DeviceGate $device_gate)
    {
        $device_gate->delete();

        return redirect()->route('device_gates.index')->with('success', 'Device Gate berhasil dihapus.');
    }

    public function openGate(DeviceGate $device_gate)
    {
        try {
            $apiOpenGate = \App\Models\Api::find(9);
            if ($apiOpenGate) {
                $url = $apiOpenGate->name;
                $payload = [
                    "sn" => $device_gate->sn
                ];

                \Illuminate\Support\Facades\Log::info("Mencoba push data Open Gate ke URL: $url", ['payload' => $payload]);
                
                $response = \Illuminate\Support\Facades\Http::timeout(3)->post($url, $payload);
                
                \Illuminate\Support\Facades\Log::info("Respons dari Mesin (SN: {$device_gate->sn}): " . $response->status(), ['body' => $response->body()]);
                
                if ($response->successful()) {
                    return back()->with('success', 'Perintah Open Gate berhasil dikirim ke ' . $device_gate->name);
                } else {
                    return back()->with('error', 'Gagal membuka gate. Respons mesin: ' . $response->status());
                }
            }
            return back()->with('error', 'Konfigurasi API Open Gate (ID 9) tidak ditemukan.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('API Open Gate Failed: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memanggil API: ' . $e->getMessage());
        }
    }

    public function rebootGate(DeviceGate $device_gate)
    {
        try {
            $apiReboot = \App\Models\Api::find(13);
            if ($apiReboot) {
                $url = $apiReboot->name;
                $payload = [
                    "sn" => $device_gate->sn
                ];

                \Illuminate\Support\Facades\Log::info("Mencoba push data Reboot ke URL: $url", ['payload' => $payload]);
                
                $response = \Illuminate\Support\Facades\Http::timeout(3)->post($url, $payload);
                
                \Illuminate\Support\Facades\Log::info("Respons dari Mesin (SN: {$device_gate->sn}): " . $response->status(), ['body' => $response->body()]);
                
                if ($response->successful()) {
                    return back()->with('success', 'Perintah Reboot berhasil dikirim ke ' . $device_gate->name);
                } else {
                    return back()->with('error', 'Gagal merestart gate. Respons mesin: ' . $response->status());
                }
            }
            return back()->with('error', 'Konfigurasi API Reboot (ID 13) tidak ditemukan.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('API Reboot Failed: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memanggil API: ' . $e->getMessage());
        }
    }
}
