<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class wonder extends Model
{
    protected $table = 'wonder';
    protected $Primarykey = ['id'];
    protected $guarded = ['id'];
}
