<?php

namespace App\Helpers;

use App\Models\ParkingSession;
use App\Models\Payment;
use Illuminate\Support\Str;

class ParkingHelper
{
    /**
     * Generate a unique ticket number: TKT-YYYYMMDD-XXXXX
     */
    public static function generateTicketNumber(): string
    {
        do {
            $number = 'TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (ParkingSession::where('ticket_number', $number)->exists());

        return $number;
    }

    /**
     * Generate a unique receipt number: RCP-YYYYMMDD-XXXXX
     */
    public static function generateReceiptNumber(): string
    {
        do {
            $number = 'RCP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Payment::where('receipt_number', $number)->exists());

        return $number;
    }

    /**
     * Format duration in minutes to human-readable string.
     * e.g. 75 → "1 jam 15 menit"
     */
    public static function formatDuration(int $minutes): string
    {
        if ($minutes < 60) {
            return "{$minutes} menit";
        }

        $hours   = intdiv($minutes, 60);
        $remains = $minutes % 60;

        $label = "{$hours} jam";
        if ($remains > 0) {
            $label .= " {$remains} menit";
        }

        return $label;
    }

    /**
     * Format rupiah.
     * e.g. 15000 → "Rp 15.000"
     */
    public static function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Normalize vehicle plate (uppercase, strip spaces).
     */
    public static function normalizePlate(string $plate): string
    {
        return strtoupper(preg_replace('/\s+/', ' ', trim($plate)));
    }

    /**
     * Calculate the percentage change between two values.
     */
    public static function percentageChange(float $old, float $new): float
    {
        if ($old == 0) return $new > 0 ? 100 : 0;
        return round((($new - $old) / $old) * 100, 2);
    }

    /**
     * Get status badge color (Flowbite classes).
     */
    public static function sessionStatusBadge(string $status): array
    {
        return match ($status) {
            'active'    => ['color' => 'blue',   'label' => 'Aktif'],
            'completed' => ['color' => 'green',  'label' => 'Selesai'],
            'overstay'  => ['color' => 'yellow', 'label' => 'Overstay'],
            'cancelled' => ['color' => 'red',    'label' => 'Dibatalkan'],
            default     => ['color' => 'gray',   'label' => ucfirst($status)],
        };
    }

    /**
     * Get payment status badge color (Flowbite classes).
     */
    public static function paymentStatusBadge(string $status): array
    {
        return match ($status) {
            'paid'    => ['color' => 'green',  'label' => 'Lunas'],
            'prepaid' => ['color' => 'purple', 'label' => 'Prabayar'],
            'unpaid'  => ['color' => 'red',    'label' => 'Belum Bayar'],
            'exempt'  => ['color' => 'gray',   'label' => 'Gratis'],
            default   => ['color' => 'gray',   'label' => ucfirst($status)],
        };
    }
}
