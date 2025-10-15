<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\User;

class Checklist extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'theme', 
        'title',
        'status',
        'user_id',
           
    ];


    public function checklists() {
        return $this->hasMany(Checklist::class, 'id');
    }
    

    

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // 'user_id' alanına bağlı
    }
}
