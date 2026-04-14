<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\StatisticsHelper;
use App\Http\Controllers\BaseController;
use App\Models\Gate;
use App\Models\Location;
use App\Models\ParkingSession;
use App\Models\User;

class DashboardController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('admin') ?? $next($req));
    }

    public function index()
    {
        $summary = StatisticsHelper::dashboardSummary();
        $today   = now()->toDateString();

        $recentSessions = ParkingSession::with(['gateIn', 'member.user', 'operatorIn'])
            ->today()
            ->latest('entry_time')
            ->limit(10)
            ->get();

        $dailyRevenue = StatisticsHelper::dailyRevenue(
            now()->subDays(6)->toDateString(),
            $today
        );

        $topPlates = StatisticsHelper::mostFrequentPlates(
            now()->subDays(29)->toDateString(),
            $today,
            5
        );

        $locations     = Location::active()->withCount('zones')->get();
        $activeGates   = Gate::active()->count();
        $totalOperators = User::active()->byRole('operator')->count();

        return view('admin.dashboard', compact(
            'summary', 'recentSessions', 'dailyRevenue',
            'topPlates', 'locations', 'activeGates', 'totalOperators'
        ));
    }
}
