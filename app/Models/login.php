<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class login extends Authenticatable
{
    use HasFactory;

    protected $fillable =[
        'userid',
        'password',
    ];

    protected $hidden = [
        'password',
        'rember_token',
    ];

}
