<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'member_code', 'vehicle_plate', 'vehicle_type',
        'vehicle_brand', 'vehicle_color', 'balance', 'membership_expires', 'is_active',
    ];

    protected $casts = [
        'balance'             => 'decimal:2',
        'membership_expires'  => 'date',
        'is_active'           => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parkingSessions()
    {
        return $this->hasMany(ParkingSession::class);
    }

    public function isActive(): bool
    {
        if (!$this->is_active) return false;
        if ($this->membership_expires && $this->membership_expires->isPast()) return false;
        return true;
    }

    public function hasEnoughBalance(float $amount): bool
    {
        return (float) $this->balance >= $amount;
    }

    public function deductBalance(float $amount): void
    {
        $this->decrement('balance', $amount);
    }

    public function topUpBalance(float $amount): void
    {
        $this->increment('balance', $amount);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('membership_expires')
                  ->orWhere('membership_expires', '>=', now());
            });
    }

    public function scopeByPlate($query, string $plate)
    {
        return $query->where('vehicle_plate', strtoupper(trim($plate)));
    }
}
