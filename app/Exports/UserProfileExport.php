<?php

namespace App\Exports;

use App\Models\UserProfile;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserProfileExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return UserProfile::with(['department', 'branch', 'company'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'NAMA',
            'BEGIN_DATE',
            'END_DATE',
            'BIRTHDAY',
            'DEPARTEMEN_ID',
            'CABANG_ID',
            'PERUSAHAAN_ID',
            'KARTU',
            'NO_IDENTITAS',
            'MEMBER_NO',
            'FOTO',
        ];
    }

    public function map($user): array
    {
        return [
            $user->ID,
            $user->NAME,
            $user->BEGIN_DATE,
            $user->END_DATE,
            $user->BIRTHDAY,
            $user->department ? $user->department->name : '',
            $user->branch ? $user->branch->name : '',
            $user->company ? $user->company->company_name : '',
            $user->Card,
            $user->NoIdentitas,
            $user->MemberNo,
            '',
        ];
    }
}
