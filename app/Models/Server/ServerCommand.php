<?php

namespace App\Models\Server;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServerCommand extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'command'];


}
