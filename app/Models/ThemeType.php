<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThemeType extends Model
{
    use HasFactory;

    protected $table = 'theme_types';

    protected $fillable = [
        'theme',
    ];

}
