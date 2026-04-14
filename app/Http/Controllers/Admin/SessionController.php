<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Gate;
use App\Models\ParkingSession;

class SessionController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('admin') ?? $next($req));
    }

    public function index()
    {
        // Load all sessions – simple-datatables handles filtering/pagination on client
        $sessions = ParkingSession::with([
            'gateIn', 'gateOut',
            'operatorIn', 'operatorOut',
            'member.user', 'tariff',
            'parkingSlot.zone',
        ])->latest('entry_time')->get();

        $gates = Gate::active()->get();

        return view('admin.sessions.index', compact('sessions', 'gates'));
    }

    public function show(ParkingSession $session)
    {
        $session->load([
            'gateIn.location', 'gateOut',
            'operatorIn', 'operatorOut',
            'member.user', 'tariff',
            'parkingSlot.zone',
            'payments.operator',
        ]);

        return view('admin.sessions.show', compact('session'));
    }
}
