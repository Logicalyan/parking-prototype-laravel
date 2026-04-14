<?php

namespace App\Http\Controllers\Operator;

use App\Helpers\ParkingHelper;
use App\Http\Controllers\BaseController;
use App\Models\Gate;
use App\Models\Member;
use App\Models\OperatorGate;
use App\Models\ParkingSession;
use App\Models\ParkingSlot;
use Illuminate\Http\Request;

class EntryController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('operator') ?? $next($req));
    }

    public function index()
    {
        $gate = $this->getAssignedEntryGate();

        if (!$gate) {
            return view('operator.entry.no-gate');
        }

        $recentSessions = ParkingSession::with(['member.user'])
            ->where('gate_in_id', $gate->id)
            ->today()
            ->latest('entry_time')
            ->limit(20)
            ->get();

        $availableSlots = ParkingSlot::available()
            ->whereHas('zone', fn($q) => $q->where('location_id', $gate->location_id))
            ->with('zone')
            ->get()
            ->groupBy('zone.name');

        return view('operator.entry.index', compact('gate', 'recentSessions', 'availableSlots'));
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'vehicle_plate' => 'required|string|max:20',
            'vehicle_type'  => 'required|in:motorcycle,car,truck',
            'slot_id'       => 'nullable|exists:parking_slots,id',
            'member_plate'  => 'nullable|string|max:20',
        ]);

        $gate = $this->getAssignedEntryGate();
        if (!$gate) {
            return $this->backWithError('Anda tidak ditugaskan di gate manapun hari ini.');
        }

        $plate  = ParkingHelper::normalizePlate($request->vehicle_plate);
        $member = null;

        // Look up member by plate
        if ($request->filled('member_plate') || $request->filled('vehicle_plate')) {
            $member = Member::active()
                ->byPlate($plate)
                ->with('user')
                ->first();
        }

        // Check already active session
        $existing = ParkingSession::active()->byPlate($plate)->first();
        if ($existing) {
            return $this->backWithError("Kendaraan {$plate} masih aktif di dalam (Tiket: {$existing->ticket_number}).");
        }

        // Get tariff
        $tariff = $gate->location->activeTariff($request->vehicle_type);

        // Assign slot if given
        $slot = null;
        if ($request->slot_id) {
            $slot = ParkingSlot::find($request->slot_id);
            if (!$slot || !$slot->isAvailable()) {
                return $this->backWithError('Slot parkir tidak tersedia.');
            }
        }

        // Create session
        $session = ParkingSession::create([
            'ticket_number'  => ParkingHelper::generateTicketNumber(),
            'vehicle_plate'  => $plate,
            'vehicle_type'   => $request->vehicle_type,
            'gate_in_id'     => $gate->id,
            'operator_in_id' => auth()->id(),
            'tariff_id'      => $tariff?->id,
            'member_id'      => $member?->id,
            'parking_slot_id'=> $slot?->id,
            'entry_time'     => now(),
            'session_status' => 'active',
            'payment_status' => 'unpaid',
        ]);

        // Occupy the slot
        $slot?->occupy($session);

        return redirect()->route('operator.entry.ticket', $session)
            ->with('success', 'Kendaraan berhasil masuk. Ticket dicetak.');
    }

    public function ticket(ParkingSession $session)
    {
        $session->load(['gateIn.location', 'member.user', 'tariff', 'parkingSlot.zone']);
        return view('operator.entry.ticket', compact('session'));
    }

    private function getAssignedEntryGate(): ?Gate
    {
        $assignment = OperatorGate::where('user_id', auth()->id())
            ->where('assigned_date', today())
            ->where('is_active', true)
            ->with('gate')
            ->whereHas('gate', fn($q) => $q->active()->entry())
            ->first();

        return $assignment?->gate;
    }
}
