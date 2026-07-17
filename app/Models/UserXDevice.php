<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserXDevice extends Model
{
    use HasFactory;

    protected $table = 'usersxdevice';
    public $timestamps = false;
    protected $guarded = ['id'];
}
