<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorCard extends Model
{
    use HasFactory;

    protected $table = 'tbl_visitor_card';
    protected $primaryKey = 'card_id';
    const CREATED_AT = 'created_date';
    const UPDATED_AT = 'updated_date';

    protected $guarded = [];

    public function visitLogs()
    {
        return $this->hasMany(VisitLog::class, 'card_id', 'card_id');
    }
}
