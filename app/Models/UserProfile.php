<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $table = 'usersprofile';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    
    protected $fillable = [
        'NAME', 'ACC_MODE', 'PIN', 'DOOR_GRP', 'BEGIN_DATE', 'END_DATE', 
        'BIRTHDAY', 'Depid', 'MemberNo', 'Branchid', 'company_id', 'photo', 'Card', 
        'NoIdentitas', 'Timezone', 'shiftpatternID', 'PASSWORD', 'user_type', 'flag'
    ];
    
    public function department()
    {
        return $this->belongsTo(Department::class, 'Depid', 'id');
    }
    
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'Branchid', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'company_id');
    }
}
