<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class CustomUser extends Authenticatable
{
    use HasFactory;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = true;

    protected $fillable = [
        'user_fname',
        'user_lname',
        'user_login',
        'user_password',
        'user_create_datetime'
    ];

    protected $hidden = [
        'user_password',
    ];

    protected $casts = [
        'user_create_datetime' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Accessor for full name
    public function getFullNameAttribute()
    {
        return $this->user_fname . ' ' . $this->user_lname;
    }

    // Mutator for password hashing
    public function setUserPasswordAttribute($value)
    {
        $this->attributes['user_password'] = Hash::make($value);
    }

    // Scope for searching users
    public function scopeSearch($query, $search)
    {
        return $query->where('user_fname', 'like', "%{$search}%")
                    ->orWhere('user_lname', 'like', "%{$search}%")
                    ->orWhere('user_login', 'like', "%{$search}%");
    }

    // Tell Laravel which field to use for password verification
    public function getAuthPassword()
    {
        return $this->user_password;
    }

    // Tell Laravel which field to use for username
    public function getAuthIdentifierName()
    {
        return 'user_login';
    }
}
