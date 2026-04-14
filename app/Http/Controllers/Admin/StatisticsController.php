<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ParkingHelper;
use App\Helpers\StatisticsHelper;
use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;

class StatisticsController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('admin') ?? $next($req));
    }

    public function index(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->toDateString());

        $data = [
            'from'                => $from,
            'to'                  => $to,
            'total_revenue'       => StatisticsHelper::totalRevenue($from, $to),
            'highest_date'        => StatisticsHelper::highestRevenueDate($from, $to),
            'lowest_date'         => StatisticsHelper::lowestRevenueDate($from, $to),
            'avg_per_weekday'     => StatisticsHelper::averageRevenuePerWeekday($from, $to),
            'daily_revenue'       => StatisticsHelper::dailyRevenue($from, $to),
            'most_frequent_plates'=> StatisticsHelper::mostFrequentPlates($from, $to),
            'longest_parking'     => StatisticsHelper::longestParkingPlates($from, $to),
            'top_entry_operators' => StatisticsHelper::topEntryOperators($from, $to),
            'top_exit_operators'  => StatisticsHelper::topExitOperators($from, $to),
        ];

        return view('admin.statistics.index', $data);
    }

    public function export(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->toDateString());

        $dailyRevenue = StatisticsHelper::dailyRevenue($from, $to);

        $csv  = "Tanggal,Total Pendapatan,Jumlah Transaksi\n";
        foreach ($dailyRevenue as $row) {
            $csv .= "{$row->date}," . ParkingHelper::formatRupiah($row->total) . ",{$row->transactions}\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=statistik_{$from}_{$to}.csv",
        ]);
    }
}
