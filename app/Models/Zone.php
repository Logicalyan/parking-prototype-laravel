<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Zone extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'location_id', 'name', 'code', 'description', 'capacity', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function parkingSlots()
    {
        return $this->hasMany(ParkingSlot::class);
    }

    public function availableSlots()
    {
        return $this->parkingSlots()->where('status', 'available')->where('is_active', true);
    }

    public function occupiedSlots()
    {
        return $this->parkingSlots()->where('status', 'occupied');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
