<?php

namespace App\Models\TEBilisim;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TECommentsLikedIP extends Model
{
    use HasFactory;

    protected $connection = 'mysql3';
    protected $table = "TE_comments_liked_ip";
}
