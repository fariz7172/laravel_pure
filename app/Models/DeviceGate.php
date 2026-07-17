<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceGate extends Model
{
    use HasFactory;

    protected $table = 'devicegate';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function deviceGroup()
    {
        return $this->belongsTo(DeviceGroup::class, 'groupid', 'id');
    }
}
