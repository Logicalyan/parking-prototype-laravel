<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number', 'vehicle_plate', 'vehicle_type',
        'gate_in_id', 'gate_out_id',
        'operator_in_id', 'operator_out_id',
        'tariff_id', 'member_id', 'parking_slot_id',
        'entry_time', 'exit_time', 'duration_minutes',
        'amount_due', 'amount_paid',
        'payment_status', 'session_status',
        'prepaid_at', 'prepaid_expires_at',
        'notes',
    ];

    protected $casts = [
        'entry_time'          => 'datetime',
        'exit_time'           => 'datetime',
        'prepaid_at'          => 'datetime',
        'prepaid_expires_at'  => 'datetime',
        'amount_due'          => 'decimal:2',
        'amount_paid'         => 'decimal:2',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function gateIn()
    {
        return $this->belongsTo(Gate::class, 'gate_in_id');
    }

    public function gateOut()
    {
        return $this->belongsTo(Gate::class, 'gate_out_id');
    }

    public function operatorIn()
    {
        return $this->belongsTo(User::class, 'operator_in_id');
    }

    public function operatorOut()
    {
        return $this->belongsTo(User::class, 'operator_out_id');
    }

    public function tariff()
    {
        return $this->belongsTo(Tariff::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function parkingSlot()
    {
        return $this->belongsTo(ParkingSlot::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'session_id');
    }

    // ─── Business Logic ───────────────────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->session_status === 'active';
    }

    public function isPaid(): bool
    {
        return in_array($this->payment_status, ['paid', 'prepaid', 'exempt']);
    }

    /**
     * Check if a prepaid session is still within the grace exit window.
     */
    public function isPrepaidValid(): bool
    {
        return $this->payment_status === 'prepaid'
            && $this->prepaid_expires_at
            && now()->lessThanOrEqualTo($this->prepaid_expires_at);
    }

    /**
     * Calculate duration in minutes from entry to now (or exit).
     */
    public function calculateDuration(): int
    {
        $end = $this->exit_time ?? now();
        return (int) $this->entry_time->diffInMinutes($end);
    }

    /**
     * Calculate fee using the assigned tariff.
     */
    public function calculateFee(): float
    {
        if (!$this->tariff) return 0;
        return $this->tariff->calculate($this->calculateDuration());
    }

    /**
     * Mark session as prepaid, setting the exit window expiry.
     */
    public function markPrepaid(int $graceMinutes = 10): void
    {
        $this->update([
            'payment_status'      => 'prepaid',
            'prepaid_at'          => now(),
            'prepaid_expires_at'  => now()->addMinutes($graceMinutes),
        ]);
    }

    /**
     * Complete the session on exit.
     */
    public function complete(Gate $exitGate, User $operator): void
    {
        $duration = $this->calculateDuration();
        $fee      = $this->calculateFee();

        $this->update([
            'gate_out_id'       => $exitGate->id,
            'operator_out_id'   => $operator->id,
            'exit_time'         => now(),
            'duration_minutes'  => $duration,
            'amount_due'        => $fee,
            'session_status'    => 'completed',
        ]);

        // Release the parking slot
        $this->parkingSlot?->release();
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('session_status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('session_status', 'completed');
    }

    public function scopeByPlate($query, string $plate)
    {
        return $query->where('vehicle_plate', strtoupper(trim($plate)));
    }

    public function scopeToday($query)
    {
        return $query->whereDate('entry_time', today());
    }

    public function scopeDateRange($query, string $from, string $to)
    {
        return $query->whereBetween('entry_time', [$from . ' 00:00:00', $to . ' 23:59:59']);
    }
}
