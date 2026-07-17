<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $table = 'tbl_visitor';
    protected $primaryKey = 'visitor_id';
    const CREATED_AT = 'created_date';
    const UPDATED_AT = 'updated_date';

    protected $guarded = [];

    public function visitLogs()
    {
        return $this->hasMany(VisitLog::class, 'visitor_id', 'visitor_id');
    }
}
