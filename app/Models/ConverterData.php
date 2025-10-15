<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConverterData extends Model
{
    use HasFactory, SoftDeletes;

    // Veritabanı tablosunun ismini belirtiyoruz (Opsiyonel, çünkü Laravel varsayılan olarak tablo adını çoğul hale getirir)
    protected $table = 'converter_data';


    protected $fillable = [
        'theme',
        'old_db_name',
        'new_db_name',
        'url',
        'image',
        'reporter',
        'reporterReportage',
        'video',
        'bik_category_id',
        'archive',
        'archive_datetime',
        'user_id',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
