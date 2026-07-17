<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersData extends Model
{
    use HasFactory;

    protected $table = 'tbl_usersdata';
    public $timestamps = false;
    protected $guarded = ['id'];
}
