<?php

namespace App\Models\Server;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServerUpdateLog extends Model
{
    use HasFactory;

    protected $fillable = ['server_ip', 'message','created_at',];
}