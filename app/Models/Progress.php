<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $table = 'progress';

    protected $fillable = ['id','type', 'theme', 'progress'];

    protected $dates = ['created_at', 'updated_at'];

    
}
