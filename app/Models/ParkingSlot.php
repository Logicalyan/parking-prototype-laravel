<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'zone_id', 'slot_number', 'vehicle_type', 'status', 'current_session_id', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function currentSession()
    {
        return $this->belongsTo(ParkingSession::class, 'current_session_id');
    }

    public function sessions()
    {
        return $this->hasMany(ParkingSession::class, 'parking_slot_id');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available' && $this->is_active;
    }

    public function occupy(ParkingSession $session): void
    {
        $this->update(['status' => 'occupied', 'current_session_id' => $session->id]);
    }

    public function release(): void
    {
        $this->update(['status' => 'available', 'current_session_id' => null]);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('is_active', true);
    }
}
