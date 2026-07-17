<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purpose extends Model
{
    use HasFactory;

    protected $table = 'tbl_purpose';
    protected $primaryKey = 'purpose_id';
    const CREATED_AT = 'created_date';
    const UPDATED_AT = 'updated_date';

    protected $guarded = [];

    public function visitLogs()
    {
        return $this->hasMany(VisitLog::class, 'purpose_id', 'purpose_id');
    }
}
