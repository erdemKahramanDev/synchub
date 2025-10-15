<?php

namespace App\Models\TEBilisim;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TEMagazine extends Model
{
    use HasFactory;
    
    protected $connection = 'mysql3';
    protected $table = "TE_magazine";
}
