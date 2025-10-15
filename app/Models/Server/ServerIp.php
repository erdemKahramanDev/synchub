<?php

namespace App\Models\Server;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServerIp extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $fillable = ['name', 'ip_address'];
}
