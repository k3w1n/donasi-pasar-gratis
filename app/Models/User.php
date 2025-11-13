<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'firebase_uid',
        'name',
        'email',
        'phone',
        'role',
        'photo_url',
        'organization_name',
        'description',
        'address',
        'latitude',
        'longitude',
        'is_active',
        'last_login_at',
        'fcm_token',
    ];

    protected $hidden = [
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function donationsAsDonor()
    {
        return $this->hasMany(Donation::class, 'donor_id');
    }

    public function donationsAsCommunity()
    {
        return $this->hasMany(Donation::class, 'community_id');
    }

    // Scopes
    public function scopeDonatur($query)
    {
        return $query->where('role', 'donatur');
    }

    public function scopeKomunitas($query)
    {
        return $query->where('role', 'komunitas');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helpers
    public function isDonatur()
    {
        return $this->role === 'donatur';
    }

    public function isKomunitas()
    {
        return $this->role === 'komunitas';
    }
}
