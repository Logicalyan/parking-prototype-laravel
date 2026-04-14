<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Role helpers
    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isOperator(): bool { return $this->role === 'operator'; }
    public function isMember(): bool   { return $this->role === 'member'; }

    // Relationships
    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function operatorGates()
    {
        return $this->hasMany(OperatorGate::class);
    }

    public function sessionsAsEntryOperator()
    {
        return $this->hasMany(ParkingSession::class, 'operator_in_id');
    }

    public function sessionsAsExitOperator()
    {
        return $this->hasMany(ParkingSession::class, 'operator_out_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'operator_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }
}
