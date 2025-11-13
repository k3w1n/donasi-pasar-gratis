<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_code',
        'donor_id',
        'community_id',
        'item_category',
        'item_name',
        'quantity',
        'unit',
        'condition',
        'description',
        'pickup_address',
        'pickup_latitude',
        'pickup_longitude',
        'pickup_notes',
        'status',
        'accepted_at',
        'picked_up_at',
        'distributed_at',
        'cancelled_at',
        'cancellation_reason',
        'rejection_reason',
    ];

    protected $casts = [
        'pickup_latitude' => 'float',
        'pickup_longitude' => 'float',
        'quantity' => 'integer',
        'accepted_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'distributed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function donor()
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function community()
    {
        return $this->belongsTo(User::class, 'community_id');
    }

    public function photos()
    {
        return $this->hasMany(DonationPhoto::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('item_category', $category);
    }

    // Helpers
    public static function generateDonationCode()
    {
        $date = now()->format('Ymd');
        $latest = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $number = $latest ? ((int) substr($latest->donation_code, -4)) + 1 : 1;

        return sprintf('DON-%s-%04d', $date, $number);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isAccepted()
    {
        return $this->status === 'accepted';
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'accepted']);
    }

    public function canBeAccepted()
    {
        return $this->status === 'pending';
    }
}
