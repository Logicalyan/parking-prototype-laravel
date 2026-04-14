<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Location;
use App\Models\ParkingSlot;
use App\Models\Zone;
use Illuminate\Http\Request;

class LocationController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(fn($req, $next) => $this->requireRole('admin') ?? $next($req));
    }

    // ── Locations ────────────────────────────────────────────────────────

    public function index()
    {
        $locations = Location::withCount(['zones', 'gates'])->latest()->get();
        return view('admin.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.locations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'address' => 'nullable|string',
            'city'    => 'nullable|string|max:100',
            'phone'   => 'nullable|string|max:20',
        ]);

        Location::create($data);
        return $this->successRedirect('admin.locations.index', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Location $location)
    {
        $location->load(['zones.parkingSlots', 'gates']);
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'address'   => 'nullable|string',
            'city'      => 'nullable|string|max:100',
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $location->update($data);
        return $this->successRedirect('admin.locations.index', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return $this->backWithSuccess('Lokasi berhasil dihapus.');
    }

    // ── Zones ────────────────────────────────────────────────────────────

    public function storeZone(Request $request, Location $location)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'code'        => 'required|string|max:10',
            'description' => 'nullable|string',
            'capacity'    => 'required|integer|min:1',
        ]);

        $location->zones()->create($data);
        return $this->backWithSuccess("Zona {$data['name']} berhasil ditambahkan.");
    }

    public function updateZone(Request $request, Zone $zone)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'code'        => 'required|string|max:10',
            'description' => 'nullable|string',
            'capacity'    => 'required|integer|min:1',
            'is_active'   => 'boolean',
        ]);

        $zone->update($data);
        return $this->backWithSuccess('Zona berhasil diperbarui.');
    }

    public function destroyZone(Zone $zone)
    {
        $zone->delete();
        return $this->backWithSuccess('Zona berhasil dihapus.');
    }

    // ── Parking Slots ─────────────────────────────────────────────────────

    public function storeSlots(Request $request, Zone $zone)
    {
        $request->validate([
            'prefix'       => 'required|string|max:10',
            'start_number' => 'required|integer|min:1',
            'count'        => 'required|integer|min:1|max:200',
            'vehicle_type' => 'required|in:motorcycle,car,truck,all',
        ]);

        $slots = [];
        $now   = now();
        for ($i = 0; $i < $request->count; $i++) {
            $num    = str_pad($request->start_number + $i, 3, '0', STR_PAD_LEFT);
            $slots[] = [
                'zone_id'      => $zone->id,
                'slot_number'  => $request->prefix . '-' . $num,
                'vehicle_type' => $request->vehicle_type,
                'status'       => 'available',
                'is_active'    => true,
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
        }

        ParkingSlot::insert($slots);
        return $this->backWithSuccess("{$request->count} slot parkir berhasil dibuat.");
    }

    public function updateSlot(Request $request, ParkingSlot $slot)
    {
        $data = $request->validate([
            'slot_number'  => 'required|string|max:20',
            'vehicle_type' => 'required|in:motorcycle,car,truck,all',
            'status'       => 'required|in:available,occupied,reserved,maintenance',
            'is_active'    => 'boolean',
        ]);

        $slot->update($data);
        return $this->backWithSuccess('Slot berhasil diperbarui.');
    }
}
