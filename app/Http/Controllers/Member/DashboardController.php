<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\BaseController;
use App\Models\ParkingSession;
use Illuminate\Http\Request;

class DashboardController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('member') ?? $next($req));
    }

    public function index()
    {
        $member = auth()->user()->member;

        if (!$member) {
            return view('member.no-membership');
        }

        $activeSession = ParkingSession::active()
            ->where('member_id', $member->id)
            ->with(['gateIn.location', 'parkingSlot.zone', 'tariff'])
            ->first();

        $recentSessions = ParkingSession::where('member_id', $member->id)
            ->with(['payments', 'gateIn.location', 'parkingSlot'])
            ->latest('entry_time')
            ->limit(10)
            ->get();

        $totalVisitsThisMonth = ParkingSession::where('member_id', $member->id)
            ->whereMonth('entry_time', now()->month)
            ->count();

        return view('member.dashboard', compact(
            'member', 'activeSession', 'recentSessions', 'totalVisitsThisMonth'
        ));
    }

    public function history()
    {
        $member = auth()->user()->member;

        // All sessions — simple-datatables handles pagination client-side
        $sessions = ParkingSession::where('member_id', $member->id)
            ->with(['payments', 'gateIn.location', 'parkingSlot.zone'])
            ->latest('entry_time')
            ->get();

        return view('member.history', compact('member', 'sessions'));
    }
}
