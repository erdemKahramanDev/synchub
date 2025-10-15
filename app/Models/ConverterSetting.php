<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConverterSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'theme',
        'source_db',
        'te_db',
        'image_folder',
        'image_folder_last',
        'data_folder',
        'data_folder_last',
        'common_folder',
    ];
}
