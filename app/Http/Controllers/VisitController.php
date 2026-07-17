<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Purpose;
use App\Models\VisitLog;
use App\Models\Visitor;
use App\Models\VisitorCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VisitController extends Controller
{
    /**
     * Menampilkan daftar tamu yang sedang aktif (CHECKED_IN)
     */
    public function index(Request $request)
    {
        $start_date = $request->query('start_date', Carbon::today()->toDateString());
        $end_date = $request->query('end_date', Carbon::today()->toDateString());

        $activeVisits = VisitLog::with(['visitor', 'company', 'purpose', 'card'])
            ->where('status', 'CHECKED_IN')
            ->when($request->filled('purpose_id'), function ($query) use ($request) {
                return $query->where('purpose_id', $request->query('purpose_id'));
            })
            ->whereBetween('check_in_time', [
                Carbon::parse($start_date)->startOfDay(),
                Carbon::parse($end_date)->endOfDay()
            ])
            ->orderBy('check_in_time', 'desc')
            ->get();

        $purposes = Purpose::where('is_active', true)->orderBy('purpose_name')->get();
        $purpose_id = $request->query('purpose_id');

        return view('visits.index', compact('activeVisits', 'start_date', 'end_date', 'purposes', 'purpose_id'));
    }

    /**
     * Menampilkan halaman historis kunjungan
     */
    public function history(Request $request)
    {
        $start_date = $request->query('start_date', Carbon::today()->toDateString());
        $end_date = $request->query('end_date', Carbon::today()->toDateString());

        $history = VisitLog::with(['visitor', 'company', 'purpose', 'card'])
            ->whereIn('status', ['CHECKED_OUT', 'CANCELLED'])
            ->when($request->filled('purpose_id'), function ($query) use ($request) {
                return $query->where('purpose_id', $request->query('purpose_id'));
            })
            ->whereBetween('check_in_time', [
                Carbon::parse($start_date)->startOfDay(),
                Carbon::parse($end_date)->endOfDay()
            ])
            ->orderBy('check_in_time', 'desc')
            ->paginate(20)
            ->appends(['start_date' => $start_date, 'end_date' => $end_date, 'purpose_id' => $request->query('purpose_id')]);

        $purposes = Purpose::where('is_active', true)->orderBy('purpose_name')->get();
        $purpose_id = $request->query('purpose_id');

        return view('visits.history', compact('history', 'start_date', 'end_date', 'purposes', 'purpose_id'));
    }

    /**
     * Menampilkan form Check-In
     */
    public function create()
    {
        $companies = Company::where('is_active', true)->orderBy('company_name')->get();
        $purposes = Purpose::where('is_active', true)->orderBy('purpose_name')->get();
        $cards = VisitorCard::where('status', 'AVAILABLE')->orderBy('card_number')->get();

        return view('visits.form', compact('companies', 'purposes', 'cards'));
    }

    /**
     * Mencari data visitor via AJAX berdasarkan NIK/Identitas
     */
    public function searchVisitor(Request $request)
    {
        $identity_no = $request->query('identity_no');
        if (!$identity_no) {
            return response()->json(['found' => false]);
        }

        $visitor = Visitor::where('identity_no', $identity_no)->first();
        
        // Cek Blacklist
        $blacklist = \App\Models\Blacklist::where('identity_no', $identity_no)
            ->where('is_active', true)
            ->where(function($query) {
                $query->whereNull('start_date')
                      ->orWhere('start_date', '<=', \Carbon\Carbon::today());
            })
            ->where(function($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', \Carbon\Carbon::today());
            })
            ->first();

        if ($visitor) {
            return response()->json([
                'found' => true,
                'data' => $visitor,
                'is_blacklisted' => $blacklist ? true : false,
                'blacklist_reason' => $blacklist ? $blacklist->reason : null
            ]);
        }

        if ($blacklist) {
            return response()->json([
                'found' => false,
                'is_blacklisted' => true,
                'blacklist_reason' => $blacklist->reason
            ]);
        }

        return response()->json(['found' => false, 'is_blacklisted' => false]);
    }

    /**
     * Mengambil seluruh data wajah yang terdaftar untuk FaceMatcher
     */
    public function faces()
    {
        $visitors = Visitor::whereNotNull('face_descriptor')->get(['visitor_id', 'full_name', 'identity_no', 'phone_number', 'face_descriptor']);
        
        // Mem-parsing string JSON dari DB menjadi array agar siap dikirim
        $data = $visitors->map(function($visitor) {
            return [
                'identity_no'     => $visitor->identity_no,
                'full_name'       => $visitor->full_name,
                'phone'           => $visitor->phone_number,
                'face_descriptor' => json_decode($visitor->face_descriptor)
            ];
        });

        return response()->json($data);
    }

    /**
     * Menyimpan data Check-In
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Data Visitor
            'identity_type' => 'required|in:KTP,SIM,PASSPORT',
            'identity_no'   => 'required|string|max:50',
            'full_name'     => 'required|string|max:200',
            'phone'         => 'nullable|string|max:30',
            
            // Data Kunjungan
            'company_id'    => 'required|exists:tbl_company,company_id',
            'purpose_id'    => 'nullable|exists:tbl_purpose,purpose_id',
            'card_id'       => 'required|exists:tbl_visitor_card,card_id',
            'host_name'     => 'nullable|string|max:100',
            'notes'         => 'nullable|string',
        ]);

        // PROTEKSI BLACKLIST (Hard Block)
        $isBlacklisted = \App\Models\Blacklist::where('identity_type', $validated['identity_type'])
            ->where('identity_no', $validated['identity_no'])
            ->where('is_active', true)
            ->where(function($query) {
                $query->whereNull('start_date')
                      ->orWhere('start_date', '<=', \Carbon\Carbon::today());
            })
            ->where(function($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', \Carbon\Carbon::today());
            })
            ->exists();

        if ($isBlacklisted) {
            return back()->withInput()->with('error', 'PENOLAKAN SISTEM: Tamu ini masuk dalam daftar Blacklist dan dilarang memasuki area gedung!');
        }

        try {
            DB::beginTransaction();

            // 1. Cek atau Buat Visitor
            $visitor = Visitor::where('identity_type', $validated['identity_type'])
                              ->where('identity_no', $validated['identity_no'])
                              ->first();

            $faceDescriptor = $request->input('face_descriptor'); // JSON string from JS

            if (!$visitor) {
                $visitor = Visitor::create([
                    'identity_type'   => $validated['identity_type'],
                    'identity_no'     => $validated['identity_no'],
                    'full_name'       => $validated['full_name'],
                    'phone_number'    => $validated['phone'] ?? null,
                    'face_descriptor' => $faceDescriptor
                ]);
            } else {
                // Update data kontak jika ada perubahan
                $updateData = [
                    'full_name'    => $validated['full_name'],
                    'phone_number' => $validated['phone'] ?? null,
                ];

                // Jika tamu ini sebelumnya belum punya face descriptor, maka tambahkan
                if (!$visitor->face_descriptor && $faceDescriptor) {
                    $updateData['face_descriptor'] = $faceDescriptor;
                }

                $visitor->update($updateData);
            }

            // Proses Foto (JPEG) jika ada
            $photoData = $request->input('photo_data');
            if ($photoData && preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
                $data = substr($photoData, strpos($photoData, ',') + 1);
                $type = strtolower($type[1]); // jpeg
                $data = base64_decode($data);
                
                if ($data !== false) {
                    $filename = 'visitors/' . $visitor->visitor_id . '_' . time() . '.jpg';
                    \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $data);
                    
                    // Update visitor dengan path foto terbaru
                    $visitor->update(['photo_path' => $filename]);
                }
            }

            // 2. Cek ketersediaan Kartu (Double check untuk mencegah race condition)
            $card = VisitorCard::where('card_id', $validated['card_id'])
                               ->where('status', 'AVAILABLE')
                               ->lockForUpdate()
                               ->first();
            
            if (!$card) {
                DB::rollBack();
                return back()->withInput()->withErrors(['card_id' => 'Kartu ini baru saja digunakan atau tidak tersedia. Silakan pilih kartu lain.']);
            }

            // 3. Simpan Visit Log
            VisitLog::create([
                'visitor_id'    => $visitor->visitor_id,
                'company_id'    => $validated['company_id'],
                'purpose_id'    => $validated['purpose_id'],
                'card_id'       => $validated['card_id'],
                'host_name'     => $validated['host_name'],
                'check_in_time' => Carbon::now(),
                'identity_held' => $request->has('identity_held') ? 1 : 0,
                'status'        => 'CHECKED_IN',
                'notes'         => $validated['notes'],
                'created_by'    => auth()->id() ?? 1, // Fallback to 1 if not logged in
            ]);

            // 4. Update Status Kartu
            $card->update(['status' => 'IN_USE']);

            DB::commit();

            // PUSH DATA KE API DEVICE GATE (Face Register)
            try {
                $apiRegisterFace = \App\Models\Api::find(2);
                if ($apiRegisterFace) {
                    $url = $apiRegisterFace->name; // e.g., http://localhost:787/sztimmy/registerface
                    
                    // Ambil company dan kumpulan device gates terkait
                    $company = Company::with('deviceGroups.deviceGates')->find($validated['company_id']);
                    
                    $deviceGates = collect();
                    if ($company) {
                        foreach($company->deviceGroups as $group) {
                            foreach($group->deviceGates as $gate) {
                                if ($gate->sn) {
                                    $deviceGates->push($gate);
                                }
                            }
                        }
                    }
                    $deviceGates = $deviceGates->unique('id');

                    // Load file foto pengunjung dari storage lalu ubah ke base64 (tanpa prefix mime type)
                    $base64Image = "";
                    if ($visitor->photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($visitor->photo_path)) {
                        $imageData = \Illuminate\Support\Facades\Storage::disk('public')->get($visitor->photo_path);
                        $base64Image = base64_encode($imageData);
                    }

                    foreach($deviceGates as $gate) {
                        $payload = [
                            "sn"         => $gate->sn,
                            "userid"     => (string) $card->card_id,
                            "username"   => $validated['full_name'],
                            "type"       => "50",
                            "admin"      => "0",
                            "cardnumber" => (string) $card->rfid_code,
                            "fdata"      => $base64Image
                        ];

                        Log::info("Mencoba push data Face Register ke URL: $url", ['payload' => $payload]);
                        
                        // Request HTTP POST dengan Timeout agar UI tidak nge-hang jika mesin mati
                        $response = Http::timeout(3)->post($url, $payload);
                        
                        Log::info("Respons dari Mesin (SN: {$gate->sn}): " . $response->status(), ['body' => $response->body()]);
                    }
                }

                // PUSH DATA KE API USER ACCESS (ID 3) - Bulk Array
                $apiUserAccess = \App\Models\Api::find(3);
                if ($apiUserAccess && isset($deviceGates) && $deviceGates->count() > 0) {
                    $urlAccess = $apiUserAccess->name;
                    $accessPayload = [];
                    
                    foreach($deviceGates as $gate) {
                        $accessPayload[] = [
                            "sn" => $gate->sn,
                            "userid" => (string) $card->card_id,
                            "starttime" => Carbon::today()->format('Y-m-d 00:01:00'),
                            "endtime" => Carbon::today()->format('Y-m-d 23:59:00'),
                            "weekzone" => 0
                        ];
                    }
                    
                    Log::info("Mencoba push data User Access ke URL: $urlAccess", ['payload' => $accessPayload]);
                    
                    $responseAccess = Http::timeout(3)->post($urlAccess, $accessPayload);
                    
                    Log::info("Respons dari API User Access: " . $responseAccess->status(), ['body' => $responseAccess->body()]);
                }
            } catch (\Exception $apiException) {
                Log::error('API Face Register Push Failed: ' . $apiException->getMessage());
                // Eksekusi tetap dilanjutkan tanpa rollback karena data pengunjung sudah masuk DB lokal
            }

            return redirect()->route('visits.index')->with('success', 'Check-In berhasil! Tamu: ' . $visitor->full_name);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Melakukan Check-Out (Pengembalian Kartu)
     */
    public function checkout(Request $request, VisitLog $visit)
    {
        if ($visit->status !== 'CHECKED_IN') {
            return back()->with('error', 'Tamu ini sudah Check-Out sebelumnya.');
        }

        try {
            DB::beginTransaction();

            // 1. Update Status Kunjungan
            $visit->update([
                'check_out_time' => Carbon::now(),
                'status'         => 'CHECKED_OUT',
            ]);

            // 2. Kembalikan Status Kartu menjadi AVAILABLE
            if ($visit->card_id) {
                VisitorCard::where('card_id', $visit->card_id)->update(['status' => 'AVAILABLE']);
            }

            DB::commit();

            // PUSH DATA KE API DEVICE GATE (Delete Face)
            try {
                $apiDeleteFace = \App\Models\Api::find(6);
                if ($apiDeleteFace && $visit->card_id) {
                    $url = $apiDeleteFace->name;
                    
                    // Ambil company dan kumpulan device gates terkait
                    $company = Company::with('deviceGroups.deviceGates')->find($visit->company_id);
                    
                    $deviceGates = collect();
                    if ($company) {
                        foreach($company->deviceGroups as $group) {
                            foreach($group->deviceGates as $gate) {
                                if ($gate->sn) {
                                    $deviceGates->push($gate);
                                }
                            }
                        }
                    }
                    $deviceGates = $deviceGates->unique('id');

                    foreach($deviceGates as $gate) {
                        $payload = [
                            "sn"     => $gate->sn,
                            "userid" => (string) $visit->card_id
                        ];

                        Log::info("Mencoba push data Face Delete ke URL: $url", ['payload' => $payload]);
                        
                        $response = Http::timeout(3)->post($url, $payload);
                        
                        Log::info("Respons dari Mesin (SN: {$gate->sn}): " . $response->status(), ['body' => $response->body()]);
                    }
                }
            } catch (\Exception $apiException) {
                Log::error('API Face Delete Push Failed: ' . $apiException->getMessage());
            }

            return redirect()->route('visits.index')->with('success', 'Check-Out berhasil. Kartu ' . ($visit->card->card_number ?? '') . ' telah dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}
