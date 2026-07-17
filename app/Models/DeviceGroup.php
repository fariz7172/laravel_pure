<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceGroup extends Model
{
    use HasFactory;

    protected $table = 'devicegroup';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function deviceGates()
    {
        return $this->hasMany(DeviceGate::class, 'groupid', 'id');
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_device_group', 'device_group_id', 'company_id');
    }
}
