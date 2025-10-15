<?php

namespace App\Models\TEBilisim;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TEReportage extends Model
{
    use HasFactory;

    protected $connection = 'mysql3';
    protected $table = "TE_interviews";
}
