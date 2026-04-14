<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'address', 'city', 'phone', 'total_capacity', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function zones()
    {
        return $this->hasMany(Zone::class);
    }

    public function gates()
    {
        return $this->hasMany(Gate::class);
    }

    public function tariffs()
    {
        return $this->hasMany(Tariff::class);
    }

    public function activeTariff(string $vehicleType = 'car'): ?Tariff
    {
        return $this->tariffs()
            ->where('is_active', true)
            ->where(function ($q) use ($vehicleType) {
                $q->where('vehicle_type', $vehicleType)
                  ->orWhere('vehicle_type', 'all');
            })
            ->where('valid_from', '<=', now())
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            })
            ->orderByDesc('valid_from')
            ->first();
    }

    public function availableSlotsCount(): int
    {
        return ParkingSlot::whereHas('zone', fn($q) => $q->where('location_id', $this->id))
            ->where('status', 'available')
            ->where('is_active', true)
            ->count();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
