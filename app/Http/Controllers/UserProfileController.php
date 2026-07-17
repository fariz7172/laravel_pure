<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use App\Models\Department;
use App\Models\Branch;
use App\Models\Company;
use App\Models\DeviceGate;
use App\Models\DeviceGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class UserProfileController extends Controller
{
    public function index()
    {
        $users = UserProfile::with(['department', 'branch', 'company'])->orderBy('ID', 'desc')->paginate(20);
        $devices = DeviceGate::orderBy('name')->get();
        $deviceGroups = DeviceGroup::orderBy('name')->get();
        return view('user_profiles.index', compact('users', 'devices', 'deviceGroups'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $branches = Branch::orderBy('name')->get();
        $companies = Company::orderBy('company_name')->get();
        return view('user_profiles.form', compact('departments', 'branches', 'companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NAME' => 'required|string|max:50',
            'BEGIN_DATE' => 'required|date',
            'END_DATE' => 'required|date',
            'BIRTHDAY' => 'nullable|date',
            'Depid' => 'required|integer',
            'Branchid' => 'required|integer',
            'company_id' => 'required|integer',
            'Card' => 'nullable|string|max:15',
            'NoIdentitas' => 'nullable|string|max:30',
            'Timezone' => 'nullable|integer',
            'shiftpatternID' => 'nullable|integer',
            'PASSWORD' => 'nullable|string|max:255',
            'user_type' => 'required|in:0,1,2',
            'flag' => 'nullable|integer',
            'photo_file' => 'nullable|image|max:5120',
            'MemberNo' => 'nullable|string|max:50',
        ]);
        
        $validated['PIN'] = null;

        $validated['ACC_MODE'] = 0;
        $validated['DOOR_GRP'] = 0;
        
        if ($request->hasFile('photo_file')) {
            $validated['photo'] = $this->processAndCompressImage($request->file('photo_file')->getRealPath());
        }

        UserProfile::create($validated);
        return redirect()->route('user_profiles.index')->with('success', 'User Profile berhasil ditambahkan.');
    }

    public function edit(UserProfile $user_profile)
    {
        $departments = Department::orderBy('name')->get();
        $branches = Branch::orderBy('name')->get();
        $companies = Company::orderBy('company_name')->get();
        return view('user_profiles.form', compact('user_profile', 'departments', 'branches', 'companies'));
    }

    public function update(Request $request, UserProfile $user_profile)
    {
        $validated = $request->validate([
            'NAME' => 'required|string|max:50',
            'BEGIN_DATE' => 'required|date',
            'END_DATE' => 'required|date',
            'BIRTHDAY' => 'nullable|date',
            'Depid' => 'required|integer',
            'Branchid' => 'required|integer',
            'company_id' => 'required|integer',
            'Card' => 'nullable|string|max:15',
            'NoIdentitas' => 'nullable|string|max:30',
            'Timezone' => 'nullable|integer',
            'shiftpatternID' => 'nullable|integer',
            'PASSWORD' => 'nullable|string|max:255',
            'user_type' => 'required|in:0,1,2',
            'flag' => 'nullable|integer',
            'photo_file' => 'nullable|image|max:5120',
            'MemberNo' => 'nullable|string|max:50',
        ]);
        
        $validated['PIN'] = null;

        if ($request->hasFile('photo_file')) {
            $validated['photo'] = $this->processAndCompressImage($request->file('photo_file')->getRealPath());
        }

        $user_profile->update($validated);
        return redirect()->route('user_profiles.index')->with('success', 'User Profile berhasil diperbarui.');
    }

    public function destroy(UserProfile $user_profile)
    {
        $user_profile->delete();
        return redirect()->route('user_profiles.index')->with('success', 'User Profile berhasil dihapus.');
    }

    public function show(UserProfile $user_profile)
    {
        return redirect()->route('user_profiles.index');
    }

    public function showPhoto(UserProfile $user_profile)
    {
        if ($user_profile->photo) {
            return response($user_profile->photo)->header('Content-Type', 'image/jpeg');
        }
        return abort(404, 'No photo found');
    }

    public function syncToDevice(Request $request)
    {
        $request->validate([
            'users' => 'required|array',
            'devices' => 'required|array',
            'action' => 'required|in:register,delete'
        ]);

        $users = \App\Models\UserProfile::whereIn('ID', $request->users)->get();
        $devices = \App\Models\DeviceGate::whereIn('id', $request->devices)->get();
        
        $apiRegister = \App\Models\Api::updateOrCreate(['id' => 1], ['name' => 'http://localhost:787/sztimmy/registerface']);
        $apiAccess = \App\Models\Api::updateOrCreate(['id' => 3], ['name' => 'http://localhost:787/sztimmy/useraccess']);
        $apiDelete = \App\Models\Api::updateOrCreate(['id' => 6], ['name' => 'http://localhost:787/sztimmy/deleteface']);
        
        $isDelete = $request->action === 'delete';

        foreach ($devices as $device) {
            $accessPayload = [];
            
            foreach ($users as $user) {
                if ($isDelete) {
                    if ($device->type == 50 || $device->type == 0) {
                        try {
                            \Illuminate\Support\Facades\Http::post($apiDelete->name, [
                                'sn' => $device->sn,
                                'userid' => (string)$user->ID
                            ]);
                        } catch (\Exception $e) {}
                    }
                    
                    \App\Models\UserXDevice::where('userId', $user->ID)
                                           ->where('gateId', $device->id)
                                           ->delete();
                } else {
                    $payload1 = [
                        'sn' => $device->sn,
                        'userid' => (string)$user->ID,
                        'username' => (string)$user->NAME,
                        'type' => (string)$device->type,
                        'admin' => '0',
                        'cardnumber' => (string)($user->Card ?? "0"),
                    ];

                    if ($device->type == 50) {
                        $payload1['fdata'] = $user->photo ? base64_encode($user->photo) : '';
                    } elseif ($device->type == 0) {
                        $userData = \App\Models\UsersData::where('fid', $user->ID)->first();
                        $payload1['fdata'] = $userData ? $userData->Fp : '';
                    }

                    try {
                        \Illuminate\Support\Facades\Http::post($apiRegister->name, $payload1);
                    } catch (\Exception $e) {
                    }

                    $accessPayload[] = [
                        'sn' => $device->sn,
                        'userid' => (string)$user->ID,
                        'starttime' => \Carbon\Carbon::parse($user->BEGIN_DATE)->format('Y-m-d H:i:s'),
                        'endtime' => \Carbon\Carbon::parse($user->END_DATE)->format('Y-m-d H:i:s'),
                        'weekzone' => 0
                    ];

                    \App\Models\UserXDevice::updateOrCreate([
                        'userId' => $user->ID,
                        'gateId' => $device->id,
                    ], [
                        'Lift1' => 0,
                        'Lift2' => 0,
                        'Lift3' => 0,
                        'Lift4' => 0,
                    ]);
                }
            }

            if (!$isDelete && !empty($accessPayload)) {
                try {
                    \Illuminate\Support\Facades\Http::post($apiAccess->name, $accessPayload);
                } catch (\Exception $e) {
                }
            }
        }

        $actionText = $isDelete ? 'menghapus' : 'mengirim';
        return response()->json(['success' => true, 'message' => "Proses $actionText data (" . count($users) . " user ke " . count($devices) . " mesin) selesai."]);
    }

    public static function processAndCompressImage($filePath)
    {
        $info = getimagesize($filePath);
        if (!$info) return file_get_contents($filePath);

        $mime = $info['mime'];
        if ($mime == 'image/jpeg') $image = imagecreatefromjpeg($filePath);
        elseif ($mime == 'image/png') $image = imagecreatefrompng($filePath);
        elseif ($mime == 'image/gif') $image = imagecreatefromgif($filePath);
        else return file_get_contents($filePath); // Unsupported by GD fallback

        $width = imagesx($image);
        $height = imagesy($image);
        $maxDim = 400; // Resize to max 400px (very small, usually ~20-50kb)

        if ($width > $maxDim || $height > $maxDim) {
            $ratio = $width / $height;
            if ($ratio > 1) {
                $new_width = $maxDim;
                $new_height = $maxDim / $ratio;
            } else {
                $new_width = $maxDim * $ratio;
                $new_height = $maxDim;
            }
            
            $new_image = imagecreatetruecolor($new_width, $new_height);
            
            // Handle transparency for PNG
            if ($mime == 'image/png') {
                imagealphablending($new_image, false);
                imagesavealpha($new_image, true);
                $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
                imagefilledrectangle($new_image, 0, 0, $new_width, $new_height, $transparent);
            }

            imagecopyresampled($new_image, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagedestroy($image);
            $image = $new_image;
        }

        ob_start();
        // Convert to JPG quality 70 (high compression)
        imagejpeg($image, null, 70);
        $compressedImage = ob_get_clean();
        
        imagedestroy($image);

        return $compressedImage;
    }

    public function exportExcel()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\UserProfileExport, 'data_pengguna.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:zip,xlsx,xls,csv,txt|max:51200'
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (in_array($extension, ['xlsx', 'xls', 'csv'])) {
            // Import langsung dari Excel
            try {
                \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\UserProfileImport(), $file);
                return redirect()->route('user_profiles.index')->with('success', 'Data pengguna berhasil diimpor dari Excel.');
            } catch (\Exception $e) {
                return redirect()->route('user_profiles.index')->with('error', 'Terjadi kesalahan saat impor: ' . $e->getMessage());
            }
        } elseif ($extension === 'zip') {
            // Import dari ZIP
            $zip = new \ZipArchive;
            $res = $zip->open($file->getRealPath());
            
            $debugLog = storage_path('import_debug.txt');
            file_put_contents($debugLog, "--- START ZIP IMPORT ---\n", FILE_APPEND);

            if ($res === true) {
                $extractPath = storage_path('app/temp_import_' . time());
                $zip->extractTo($extractPath);
                $zip->close();
                
                // Cari file Excel di dalam ZIP (Hindari file hidden/temporary Mac/Windows)
                $excelFile = null;
                $files = \Illuminate\Support\Facades\File::allFiles($extractPath);
                foreach ($files as $f) {
                    $filename = $f->getFilename();
                    file_put_contents($debugLog, "File in ZIP: " . $filename . "\n", FILE_APPEND);
                    if (!str_starts_with($filename, '.') && !str_starts_with($filename, '~') && in_array(strtolower($f->getExtension()), ['xlsx', 'xls', 'csv'])) {
                        $excelFile = $f->getRealPath();
                        file_put_contents($debugLog, "Selected Excel: " . $filename . "\n", FILE_APPEND);
                        break;
                    }
                }

                if (!$excelFile) {
                    file_put_contents($debugLog, "No Excel file found. Initiating pure photo import based on MemberNo.\n", FILE_APPEND);
                    $successCount = 0;
                    foreach ($files as $f) {
                        $ext = strtolower($f->getExtension());
                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                            $memberNo = pathinfo($f->getFilename(), PATHINFO_FILENAME);
                            // Cari user berdasarkan MemberNo
                            $user = \App\Models\UserProfile::where('MemberNo', $memberNo)->first();
                            if ($user) {
                                $user->photo = self::processAndCompressImage($f->getRealPath());
                                $user->save();
                                $successCount++;
                                file_put_contents($debugLog, "Matched photo for MemberNo: $memberNo\n", FILE_APPEND);
                            } else {
                                file_put_contents($debugLog, "User with MemberNo $memberNo not found in DB.\n", FILE_APPEND);
                            }
                        }
                    }
                    \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
                    return redirect()->route('user_profiles.index')->with('success', "Upload foto batch selesai! Berhasil memperbarui $successCount foto pengguna.");
                }

                try {
                    file_put_contents($debugLog, "Executing Excel::import...\n", FILE_APPEND);
                    \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\UserProfileImport($extractPath), $excelFile);
                    file_put_contents($debugLog, "Excel::import finished successfully.\n", FILE_APPEND);
                    \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
                    return redirect()->route('user_profiles.index')->with('success', 'Data pengguna beserta foto berhasil diimpor dari ZIP.');
                } catch (\Exception $e) {
                    file_put_contents($debugLog, "EXCEPTION: " . $e->getMessage() . "\n", FILE_APPEND);
                    \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
                    return redirect()->route('user_profiles.index')->with('error', 'Terjadi kesalahan saat impor: ' . $e->getMessage());
                }
            } else {
                return redirect()->route('user_profiles.index')->with('error', 'Gagal membuka file ZIP.');
            }
        } else {
            return redirect()->route('user_profiles.index')->with('error', 'Format file tidak didukung.');
        }
    }
}
