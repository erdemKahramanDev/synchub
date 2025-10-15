<?php

namespace App\Models\TEBilisim;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TESettings extends Model
{
    use HasFactory;

    protected $connection = 'mysql3';
    protected $table = "TE_settings";

    public $timestamps = false;
    protected $fillable = [
        'key',   // Bu alanı da ekliyoruz
        'value', // Bu alanı da ekliyoruz
    ];
}
