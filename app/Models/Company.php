<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $table = 'tbl_company';
    protected $primaryKey = 'company_id';
    const CREATED_AT = 'created_date';
    const UPDATED_AT = 'updated_date';

    protected $guarded = [];

    public function visitLogs()
    {
        return $this->hasMany(VisitLog::class, 'company_id', 'company_id');
    }

    public function deviceGroups()
    {
        return $this->belongsToMany(DeviceGroup::class, 'company_device_group', 'company_id', 'device_group_id');
    }
}
