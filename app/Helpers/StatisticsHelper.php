<?php

namespace App\Helpers;

use App\Models\Payment;
use App\Models\ParkingSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StatisticsHelper
{
    /**
     * 1. Plat nomor paling sering masuk dalam rentang tanggal.
     */
    public static function mostFrequentPlates(string $from, string $to, int $limit = 10): \Illuminate\Support\Collection
    {
        return ParkingSession::selectRaw('vehicle_plate, COUNT(*) as total_visits')
            ->dateRange($from, $to)
            ->groupBy('vehicle_plate')
            ->orderByDesc('total_visits')
            ->limit($limit)
            ->get();
    }

    /**
     * 2. Plat nomor dengan durasi parkir terlama.
     */
    public static function longestParkingPlates(string $from, string $to, int $limit = 10): \Illuminate\Support\Collection
    {
        return ParkingSession::selectRaw('vehicle_plate, SUM(duration_minutes) as total_minutes, COUNT(*) as visits')
            ->completed()
            ->dateRange($from, $to)
            ->groupBy('vehicle_plate')
            ->orderByDesc('total_minutes')
            ->limit($limit)
            ->get();
    }

    /**
     * 3. Operator paling banyak menangani entry gate.
     */
    public static function topEntryOperators(string $from, string $to, int $limit = 10): \Illuminate\Support\Collection
    {
        return ParkingSession::selectRaw('operator_in_id, COUNT(*) as total_handled')
            ->with('operatorIn:id,name')
            ->dateRange($from, $to)
            ->groupBy('operator_in_id')
            ->orderByDesc('total_handled')
            ->limit($limit)
            ->get();
    }

    /**
     * 4. Operator paling banyak menangani exit gate.
     */
    public static function topExitOperators(string $from, string $to, int $limit = 10): \Illuminate\Support\Collection
    {
        return ParkingSession::selectRaw('operator_out_id, COUNT(*) as total_handled')
            ->with('operatorOut:id,name')
            ->dateRange($from, $to)
            ->whereNotNull('operator_out_id')
            ->groupBy('operator_out_id')
            ->orderByDesc('total_handled')
            ->limit($limit)
            ->get();
    }

    /**
     * 5. Total akumulasi pendapatan dalam rentang tanggal.
     */
    public static function totalRevenue(string $from, string $to): float
    {
        return (float) Payment::dateRange($from, $to)->sum('amount');
    }

    /**
     * 6. Tanggal dengan pendapatan tertinggi.
     */
    public static function highestRevenueDate(string $from, string $to): ?object
    {
        return Payment::selectRaw('DATE(paid_at) as date, SUM(amount) as total')
            ->dateRange($from, $to)
            ->groupByRaw('DATE(paid_at)')
            ->orderByDesc('total')
            ->first();
    }

    /**
     * 7. Tanggal dengan pendapatan terendah.
     */
    public static function lowestRevenueDate(string $from, string $to): ?object
    {
        return Payment::selectRaw('DATE(paid_at) as date, SUM(amount) as total')
            ->dateRange($from, $to)
            ->groupByRaw('DATE(paid_at)')
            ->orderBy('total')
            ->first();
    }

    /**
     * 8. Rata-rata pendapatan per hari dalam satu minggu penuh.
     * Returns keyed by day name (Monday–Sunday).
     */
    public static function averageRevenuePerWeekday(string $from, string $to): \Illuminate\Support\Collection
    {
        $days = Payment::selectRaw(
                'DAYOFWEEK(paid_at) as day_number,
                 DAYNAME(paid_at) as day_name,
                 AVG(daily_total) as avg_revenue'
            )
            ->fromSub(
                Payment::selectRaw('DATE(paid_at) as paid_date, SUM(amount) as daily_total')
                    ->dateRange($from, $to)
                    ->groupByRaw('DATE(paid_at)'),
                'daily'
            )
            ->groupBy('day_number', 'day_name')
            ->orderBy('day_number')
            ->get();

        return $days;
    }

    /**
     * Daily revenue chart data for a date range.
     */
    public static function dailyRevenue(string $from, string $to): \Illuminate\Support\Collection
    {
        return Payment::selectRaw('DATE(paid_at) as date, SUM(amount) as total, COUNT(*) as transactions')
            ->dateRange($from, $to)
            ->groupByRaw('DATE(paid_at)')
            ->orderBy('date')
            ->get();
    }

    /**
     * Overview summary for dashboard.
     */
    public static function dashboardSummary(): array
    {
        $today     = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $thisMonth = now()->startOfMonth()->toDateString();

        return [
            'today_revenue'        => self::totalRevenue($today, $today),
            'yesterday_revenue'    => self::totalRevenue($yesterday, $yesterday),
            'month_revenue'        => self::totalRevenue($thisMonth, $today),
            'today_sessions'       => ParkingSession::today()->count(),
            'active_sessions'      => ParkingSession::active()->count(),
            'today_entry'          => ParkingSession::today()->count(),
            'today_exit'           => ParkingSession::today()->completed()->count(),
        ];
    }
}
