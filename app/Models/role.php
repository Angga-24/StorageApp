<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // mass assignable berdasarkan migration (roles.role)
    protected $fillable = [
        'role',
    ];

    // relasi: satu role punya banyak user
    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
