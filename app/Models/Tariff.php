<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tariff extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'location_id', 'name', 'vehicle_type', 'duration_type',
        'first_hour_rate', 'next_hour_rate', 'daily_max_rate',
        'grace_period_minutes', 'prepaid_grace_minutes',
        'valid_from', 'valid_until', 'is_active',
    ];

    protected $casts = [
        'first_hour_rate'       => 'decimal:2',
        'next_hour_rate'        => 'decimal:2',
        'daily_max_rate'        => 'decimal:2',
        'valid_from'            => 'date',
        'valid_until'           => 'date',
        'is_active'             => 'boolean',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function parkingSessions()
    {
        return $this->hasMany(ParkingSession::class);
    }

    /**
     * Calculate cost for a given duration in minutes.
     */
    public function calculate(int $durationMinutes): float
    {
        if ($durationMinutes <= $this->grace_period_minutes) {
            return 0;
        }

        $hours = ceil($durationMinutes / 60);

        if ($hours <= 1) {
            $cost = (float) $this->first_hour_rate;
        } else {
            $cost = (float) $this->first_hour_rate + (($hours - 1) * (float) $this->next_hour_rate);
        }

        // Cap at daily max if set
        if ($this->daily_max_rate > 0 && $cost > $this->daily_max_rate) {
            $cost = (float) $this->daily_max_rate;
        }

        return $cost;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('valid_from', '<=', now())
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            });
    }
}
