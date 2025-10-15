<?php

namespace App\Models\TEBilisim;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TECategorieables extends Model
{
    use HasFactory;
    protected $connection = 'mysql3';
    protected $table = "TE_categorieables";
}
