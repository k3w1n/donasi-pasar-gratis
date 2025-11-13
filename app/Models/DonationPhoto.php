<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationPhoto extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'donation_id',
        'photo_url',
        'firebase_path',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'uploaded_at' => 'datetime',
    ];

    // Relationships
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
