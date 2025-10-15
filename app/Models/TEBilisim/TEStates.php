<?php

namespace App\Models\TEBilisim;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TEStates extends Model
{
    use HasFactory;

    protected $connection = 'mysql3';
    protected $table = "TE_prayertimes_states";
}
