<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitLog extends Model
{
    use HasFactory;

    protected $table = 'tbl_visit_log';
    protected $primaryKey = 'visit_id';
    const CREATED_AT = 'created_date';
    const UPDATED_AT = 'updated_date';

    protected $guarded = [];

    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'identity_held' => 'boolean',
    ];

    public function visitor()
    {
        return $this->belongsTo(Visitor::class, 'visitor_id', 'visitor_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'company_id');
    }

    public function purpose()
    {
        return $this->belongsTo(Purpose::class, 'purpose_id', 'purpose_id');
    }

    public function card()
    {
        return $this->belongsTo(VisitorCard::class, 'card_id', 'card_id');
    }
}
