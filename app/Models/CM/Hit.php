<?php

namespace App\Models\CM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hit extends Model
{
    use HasFactory;
    protected $table = "news_read_count";
}
