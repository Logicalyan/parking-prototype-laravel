<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperatorGate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'gate_id', 'assigned_date', 'shift_start', 'shift_end', 'is_active',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gate()
    {
        return $this->belongsTo(Gate::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeToday($query)
    {
        return $query->where('assigned_date', today());
    }
}
