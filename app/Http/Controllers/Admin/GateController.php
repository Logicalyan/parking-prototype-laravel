<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Gate;
use App\Models\Location;
use App\Models\OperatorGate;
use App\Models\User;
use Illuminate\Http\Request;

class GateController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('admin') ?? $next($req));
    }

    public function index()
    {
        $gates     = Gate::with('location')->latest()->get();
        $locations = Location::active()->get();
        return view('admin.gates.index', compact('gates', 'locations'));
    }

    public function create()
    {
        $locations = Location::active()->get();
        return view('admin.gates.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'name'        => 'required|string|max:100',
            'code'        => 'required|string|max:20|unique:gates',
            'type'        => 'required|in:entry,exit,both',
            'device_id'   => 'nullable|string|max:100',
        ]);

        Gate::create($data);
        return $this->successRedirect('admin.gates.index', 'Gate berhasil ditambahkan.');
    }

    public function edit(Gate $gate)
    {
        $locations        = Location::active()->get();
        $operators        = User::active()->byRole('operator')->get();
        $todayAssignments = OperatorGate::where('gate_id', $gate->id)
            ->where('assigned_date', today())
            ->with('user')
            ->get();

        return view('admin.gates.edit', compact('gate', 'locations', 'operators', 'todayAssignments'));
    }

    public function update(Request $request, Gate $gate)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'code'      => 'required|string|max:20|unique:gates,code,' . $gate->id,
            'type'      => 'required|in:entry,exit,both',
            'device_id' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $gate->update($data);
        return $this->successRedirect('admin.gates.index', 'Gate berhasil diperbarui.');
    }

    public function destroy(Gate $gate)
    {
        $gate->delete();
        return $this->backWithSuccess('Gate berhasil dihapus.');
    }

    public function assignOperator(Request $request, Gate $gate)
    {
        $data = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'assigned_date' => 'required|date',
            'shift_start'   => 'nullable|date_format:H:i',
            'shift_end'     => 'nullable|date_format:H:i',
        ]);

        OperatorGate::updateOrCreate(
            ['user_id' => $data['user_id'], 'gate_id' => $gate->id, 'assigned_date' => $data['assigned_date']],
            array_merge($data, ['gate_id' => $gate->id, 'is_active' => true])
        );

        return $this->backWithSuccess('Operator berhasil ditugaskan.');
    }

    public function removeOperator(OperatorGate $operatorGate)
    {
        $operatorGate->update(['is_active' => false]);
        return $this->backWithSuccess('Operator berhasil dilepas dari gate.');
    }
}
