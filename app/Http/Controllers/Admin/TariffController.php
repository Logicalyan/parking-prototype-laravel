<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Location;
use App\Models\Tariff;
use Illuminate\Http\Request;

class TariffController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('admin') ?? $next($req));
    }

    public function index()
    {
        $tariffs   = Tariff::with('location')->latest()->get();
        $locations = Location::active()->get();
        return view('admin.tariffs.index', compact('tariffs', 'locations'));
    }

    public function create()
    {
        $locations = Location::active()->get();
        return view('admin.tariffs.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'location_id'           => 'required|exists:locations,id',
            'name'                  => 'required|string|max:100',
            'vehicle_type'          => 'required|in:motorcycle,car,truck,all',
            'duration_type'         => 'required|in:hourly,daily,both',
            'first_hour_rate'       => 'required|numeric|min:0',
            'next_hour_rate'        => 'required|numeric|min:0',
            'daily_max_rate'        => 'nullable|numeric|min:0',
            'grace_period_minutes'  => 'required|integer|min:0|max:60',
            'prepaid_grace_minutes' => 'required|integer|min:5|max:60',
            'valid_from'            => 'required|date',
            'valid_until'           => 'nullable|date|after:valid_from',
        ]);

        Tariff::create($data);
        return $this->successRedirect('admin.tariffs.index', 'Tarif berhasil ditambahkan.');
    }

    public function edit(Tariff $tariff)
    {
        $locations = Location::active()->get();
        return view('admin.tariffs.edit', compact('tariff', 'locations'));
    }

    public function update(Request $request, Tariff $tariff)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:100',
            'vehicle_type'          => 'required|in:motorcycle,car,truck,all',
            'duration_type'         => 'required|in:hourly,daily,both',
            'first_hour_rate'       => 'required|numeric|min:0',
            'next_hour_rate'        => 'required|numeric|min:0',
            'daily_max_rate'        => 'nullable|numeric|min:0',
            'grace_period_minutes'  => 'required|integer|min:0|max:60',
            'prepaid_grace_minutes' => 'required|integer|min:5|max:60',
            'valid_from'            => 'required|date',
            'valid_until'           => 'nullable|date|after:valid_from',
            'is_active'             => 'boolean',
        ]);

        $tariff->update($data);
        return $this->successRedirect('admin.tariffs.index', 'Tarif berhasil diperbarui.');
    }

    public function destroy(Tariff $tariff)
    {
        $tariff->delete();
        return $this->backWithSuccess('Tarif berhasil dihapus.');
    }
}
