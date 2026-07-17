<?php

namespace App\Imports;

use App\Models\UserProfile;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Carbon;
use App\Models\Department;
use App\Models\Branch;
use App\Models\Company;

class UserProfileImport implements ToModel, WithHeadingRow
{
    protected $extractPath;

    public function __construct($extractPath = null)
    {
        $this->extractPath = $extractPath;
    }

    public function model(array $row)
    {
        $debugLog = storage_path('import_debug.txt');
        file_put_contents($debugLog, "RAW ROW: " . json_encode($row) . "\n", FILE_APPEND);

        // Ignore empty rows
        if (empty($row['nama'])) {
            file_put_contents($debugLog, "SKIPPED: Kolom 'nama' kosong.\n", FILE_APPEND);
            return null;
        }

        // Name to ID lookup logic
        $deptVal = $row['departemen_id'] ?? null;
        $deptId = is_numeric($deptVal) ? $deptVal : (Department::where('name', $deptVal)->value('id') ?? 1);

        $branchVal = $row['cabang_id'] ?? null;
        $branchId = is_numeric($branchVal) ? $branchVal : (Branch::where('name', $branchVal)->value('id') ?? 1);

        $compVal = $row['perusahaan_id'] ?? null;
        $compId = is_numeric($compVal) ? $compVal : (Company::where('company_name', $compVal)->value('company_id') ?? 1);

        $photoData = null;
        // Gunakan MemberNo sebagai acuan nama file foto sesuai permintaan
        $fotoName = isset($row['member_no']) ? trim($row['member_no']) : null;
        
        file_put_contents($debugLog, "Looking for Foto (by MemberNo): " . ($fotoName ?: 'NONE') . "\n", FILE_APPEND);
        
        if (!empty($fotoName) && $this->extractPath) {
            $files = \Illuminate\Support\Facades\File::allFiles($this->extractPath);
            foreach ($files as $file) {
                $filename = strtolower(trim($file->getFilename()));
                $fotoLower = strtolower($fotoName);
                if ($filename === $fotoLower || $filename === $fotoLower . '.jpg' || $filename === $fotoLower . '.png' || $filename === $fotoLower . '.jpeg') {
                    file_put_contents($debugLog, "Match found! " . $file->getRealPath() . "\n", FILE_APPEND);
                    $photoData = \App\Http\Controllers\UserProfileController::processAndCompressImage($file->getRealPath());
                    file_put_contents($debugLog, "Processed size: " . strlen((string)$photoData) . "\n", FILE_APPEND);
                    break;
                }
            }
            if (!$photoData) {
                file_put_contents($debugLog, "NO MATCH for " . $fotoName . "\n", FILE_APPEND);
            }
        }

        if (!empty($row['id'])) {
            $user = UserProfile::firstOrNew(['ID' => $row['id']]);
            if (!$user->exists) {
                $user->ID = $row['id'];
                file_put_contents($debugLog, "Creating new with ID " . $row['id'] . "\n", FILE_APPEND);
            } else {
                file_put_contents($debugLog, "Updating existing ID " . $row['id'] . "\n", FILE_APPEND);
            }
        } else {
            file_put_contents($debugLog, "Creating new, no ID\n", FILE_APPEND);
            $user = new UserProfile();
        }

        $user->NAME = $row['nama'];
        $user->BEGIN_DATE = !empty($row['begin_date']) ? Carbon::parse($row['begin_date'])->format('Y-m-d H:i:s') : Carbon::now()->format('Y-m-d H:i:s');
        $user->END_DATE = !empty($row['end_date']) ? Carbon::parse($row['end_date'])->format('Y-m-d H:i:s') : Carbon::now()->addYears(1)->format('Y-m-d H:i:s');
        $user->BIRTHDAY = !empty($row['birthday']) ? Carbon::parse($row['birthday'])->format('Y-m-d') : null;
        $user->Depid = $deptId;
        $user->Branchid = $branchId;
        $user->company_id = $compId;
        $user->Card = $row['kartu'] ?? '0';
        $user->NoIdentitas = $row['no_identitas'] ?? null;
        $user->Timezone = $row['timezone'] ?? null;
        $user->shiftpatternID = $row['shiftpattern_id'] ?? null;
        $user->user_type = $row['tipe_user'] ?? 0;
        $user->flag = $row['flag'] ?? null;
        $user->PASSWORD = null;
        $user->ACC_MODE = 0;
        $user->DOOR_GRP = 0;
        $user->MemberNo = $row['member_no'] ?? '';
        
        if ($photoData) {
            $user->photo = $photoData;
        }

        return $user;
    }
}
