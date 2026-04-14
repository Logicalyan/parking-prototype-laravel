<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id', 'operator_id', 'receipt_number',
        'amount', 'change_given', 'payment_method', 'paid_at', 'notes',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'change_given' => 'decimal:2',
        'paid_at'      => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(ParkingSession::class, 'session_id');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('paid_at', today());
    }

    public function scopeDateRange($query, string $from, string $to)
    {
        return $query->whereBetween('paid_at', [$from . ' 00:00:00', $to . ' 23:59:59']);
    }
}
