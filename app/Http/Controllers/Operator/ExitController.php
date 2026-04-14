<?php

namespace App\Http\Controllers\Operator;

use App\Helpers\ParkingHelper;
use App\Http\Controllers\BaseController;
use App\Models\Gate;
use App\Models\OperatorGate;
use App\Models\ParkingSession;
use App\Models\Payment;
use Illuminate\Http\Request;

class ExitController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('operator') ?? $next($req));
    }

    public function index()
    {
        $gate = $this->getAssignedExitGate();

        if (!$gate) {
            return view('operator.exit.no-gate');
        }

        $recentExits = ParkingSession::with(['operatorOut', 'member.user'])
            ->where('gate_out_id', $gate->id)
            ->today()
            ->completed()
            ->latest('exit_time')
            ->limit(20)
            ->get();

        return view('operator.exit.index', compact('gate', 'recentExits'));
    }

    /**
     * Step 1: Look up vehicle by plate or ticket number.
     */
    public function lookup(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:30',
        ]);

        $q = strtoupper(trim($request->input('query')));

        $session = ParkingSession::active()
            ->where(fn($query) => $query
                ->where('vehicle_plate', $q)
                ->orWhere('ticket_number', $q)
            )
            ->with(['tariff', 'member.user', 'gateIn', 'parkingSlot.zone'])
            ->first();

        if (!$session) {
            return $this->backWithError("Kendaraan / tiket '{$q}' tidak ditemukan atau sudah keluar.");
        }

        $gate     = $this->getAssignedExitGate();
        $duration = $session->calculateDuration();
        $fee      = $session->calculateFee();

        return view('operator.exit.confirm', compact('session', 'gate', 'duration', 'fee'));
    }

    /**
     * Step 2: Process payment and open gate.
     */
    public function processPayment(Request $request, ParkingSession $session)
    {
        $request->validate([
            'amount_paid'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,qris,debit,member_balance,free',
        ]);

        $gate = $this->getAssignedExitGate();
        if (!$gate) {
            return $this->backWithError('Anda tidak ditugaskan di exit gate hari ini.');
        }

        if (!$session->isActive()) {
            return $this->backWithError('Sesi parkir ini sudah tidak aktif.');
        }

        // Handle prepaid — just open if still valid
        if ($session->isPrepaidValid()) {
            $session->complete($gate, auth()->user());
            return redirect()->route('operator.exit.receipt', $session)
                ->with('success', 'Kendaraan keluar (prabayar valid).');
        }

        $duration = $session->calculateDuration();
        $fee      = $session->calculateFee();
        $paid     = (float) $request->amount_paid;

        if ($paid < $fee) {
            return $this->backWithError('Jumlah pembayaran kurang dari tagihan.');
        }

        // Complete session
        $session->complete($gate, auth()->user());
        $session->update([
            'amount_due'     => $fee,
            'amount_paid'    => $paid,
            'payment_status' => 'paid',
        ]);

        // Create payment record
        Payment::create([
            'session_id'     => $session->id,
            'operator_id'    => auth()->id(),
            'receipt_number' => ParkingHelper::generateReceiptNumber(),
            'amount'         => $fee,
            'change_given'   => max(0, $paid - $fee),
            'payment_method' => $request->payment_method,
            'paid_at'        => now(),
        ]);

        return redirect()->route('operator.exit.receipt', $session)
            ->with('success', 'Pembayaran berhasil. Gate terbuka.');
    }

    public function receipt(ParkingSession $session)
    {
        $session->load(['payments', 'gateIn', 'gateOut', 'member.user', 'tariff', 'parkingSlot.zone']);
        return view('operator.exit.receipt', compact('session'));
    }

    // ─── Prepaid flow (member only) ───────────────────────────────────────────

    public function prepay(Request $request, ParkingSession $session)
    {
        if (!$session->member) {
            return $this->backWithError('Hanya member yang dapat melakukan prabayar.');
        }

        if (!$session->isActive()) {
            return $this->backWithError('Sesi parkir ini tidak aktif.');
        }

        $fee     = $session->calculateFee();
        $member  = $session->member;
        $tariff  = $session->tariff;
        $graceMinutes = $tariff?->prepaid_grace_minutes ?? 10;

        // Deduct from member balance
        if (!$member->hasEnoughBalance($fee)) {
            return $this->backWithError('Saldo member tidak mencukupi. Saldo: ' . ParkingHelper::formatRupiah($member->balance));
        }

        $member->deductBalance($fee);
        $session->markPrepaid($graceMinutes);
        $session->update(['amount_due' => $fee, 'amount_paid' => $fee]);

        Payment::create([
            'session_id'     => $session->id,
            'operator_id'    => auth()->id(),
            'receipt_number' => ParkingHelper::generateReceiptNumber(),
            'amount'         => $fee,
            'change_given'   => 0,
            'payment_method' => 'member_balance',
            'paid_at'        => now(),
        ]);

        return $this->backWithSuccess(
            "Prabayar berhasil. Kendaraan harus keluar sebelum " .
            $session->prepaid_expires_at->format('H:i') . " ({$graceMinutes} menit)."
        );
    }

    private function getAssignedExitGate(): ?Gate
    {
        $assignment = OperatorGate::where('user_id', auth()->id())
            ->where('assigned_date', today())
            ->where('is_active', true)
            ->with('gate')
            ->whereHas('gate', fn($q) => $q->active()->exit())
            ->first();

        return $assignment?->gate;
    }
}
