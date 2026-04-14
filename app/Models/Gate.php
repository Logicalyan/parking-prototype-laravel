<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'location_id', 'name', 'code', 'type', 'device_id', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function operatorGates()
    {
        return $this->hasMany(OperatorGate::class);
    }

    public function todayOperator(): ?User
    {
        $operatorGate = $this->operatorGates()
            ->where('assigned_date', today())
            ->where('is_active', true)
            ->with('user')
            ->first();

        return $operatorGate?->user;
    }

    public function entrySessions()
    {
        return $this->hasMany(ParkingSession::class, 'gate_in_id');
    }

    public function exitSessions()
    {
        return $this->hasMany(ParkingSession::class, 'gate_out_id');
    }

    public function isEntry(): bool { return in_array($this->type, ['entry', 'both']); }
    public function isExit(): bool  { return in_array($this->type, ['exit', 'both']); }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeEntry($query)
    {
        return $query->whereIn('type', ['entry', 'both']);
    }

    public function scopeExit($query)
    {
        return $query->whereIn('type', ['exit', 'both']);
    }
}
