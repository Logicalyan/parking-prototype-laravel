@extends('layouts.app')

@section('title', 'Kelola Lokasi')
@section('header', 'Kelola Lokasi: ' . $location->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Location Edit --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informasi Lokasi</h2>
        <form method="POST" action="{{ route('admin.locations.update', $location) }}" class="space-y-4">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama *</label>
                    <input type="text" name="name" value="{{ old('name', $location->name) }}" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kota</label>
                    <input type="text" name="city" value="{{ old('city', $location->city) }}"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat</label>
                <textarea name="address" rows="2"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('address', $location->address) }}</textarea>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex-1">
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $location->phone) }}"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div class="flex items-center mt-6">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ $location->is_active ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                    <label for="is_active" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Lokasi Aktif</label>
                </div>
            </div>
            <button type="submit"
                class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
                Simpan Perubahan
            </button>
        </form>
    </div>

    {{-- Zones --}}
    @foreach($location->zones as $zone)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        {{-- Zone header --}}
        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 border-b dark:border-gray-600">
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-white">
                    Zona {{ $zone->code }}: {{ $zone->name }}
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Kapasitas: {{ $zone->capacity }} |
                    Tersedia: {{ $zone->availableSlots()->count() }} |
                    Terisi: {{ $zone->occupiedSlots()->count() }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('admin.zones.destroy', $zone) }}"
                      onsubmit="return confirm('Hapus zona ini beserta semua slotnya?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="text-xs text-red-600 hover:underline dark:text-red-500">Hapus Zona</button>
                </form>
            </div>
        </div>

        {{-- Slots DataTable --}}
        <div class="p-4">
            @if($zone->parkingSlots->isNotEmpty())
            <table id="slots-{{ $zone->id }}" data-datatable data-per-page="20">
                <thead>
                    <tr>
                        <th>Slot</th>
                        <th>Kendaraan</th>
                        <th>Status</th>
                        <th data-sortable="false" data-searchable="false">Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($zone->parkingSlots as $slot)
                    @php
                        $statusColor = match($slot->status) {
                            'available'   => 'green',
                            'occupied'    => 'red',
                            'reserved'    => 'yellow',
                            'maintenance' => 'gray',
                            default       => 'gray',
                        };
                        $statusLabel = match($slot->status) {
                            'available'   => 'Tersedia',
                            'occupied'    => 'Terisi',
                            'reserved'    => 'Dipesan',
                            'maintenance' => 'Perbaikan',
                            default       => $slot->status,
                        };
                    @endphp
                    <tr>
                        <td class="font-mono font-bold text-gray-900 dark:text-white text-sm">{{ $slot->slot_number }}</td>
                        <td class="text-xs">
                            {{ match($slot->vehicle_type) { 'motorcycle' => '🏍 Motor', 'car' => '🚗 Mobil', 'truck' => '🚛 Truk', default => '🚘 Semua' } }}
                        </td>
                        <td data-content="{{ $slot->status }}">
                            <span class="bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800 text-xs font-medium
                                         px-2 py-0.5 rounded dark:bg-{{ $statusColor }}-900 dark:text-{{ $statusColor }}-300">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td>
                            @if($slot->status === 'maintenance')
                            <form method="POST" action="{{ route('admin.slots.update', $slot) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="slot_number"  value="{{ $slot->slot_number }}">
                                <input type="hidden" name="vehicle_type" value="{{ $slot->vehicle_type }}">
                                <input type="hidden" name="status"       value="available">
                                <input type="hidden" name="is_active"    value="1">
                                <button type="submit" class="text-xs text-green-600 hover:underline dark:text-green-500">→ Tersedia</button>
                            </form>
                            @elseif($slot->status === 'available')
                            <form method="POST" action="{{ route('admin.slots.update', $slot) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="slot_number"  value="{{ $slot->slot_number }}">
                                <input type="hidden" name="vehicle_type" value="{{ $slot->vehicle_type }}">
                                <input type="hidden" name="status"       value="maintenance">
                                <input type="hidden" name="is_active"    value="1">
                                <button type="submit" class="text-xs text-orange-600 hover:underline dark:text-orange-500">→ Perbaikan</button>
                            </form>
                            @else
                            <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="text-sm text-gray-500 py-4 text-center">Belum ada slot di zona ini.</p>
            @endif

            {{-- Add Slots Form --}}
            <details class="mt-4">
                <summary class="cursor-pointer text-sm font-medium text-blue-600 hover:underline dark:text-blue-500">
                    + Tambah Slot Batch
                </summary>
                <form method="POST" action="{{ route('admin.zones.slots.store', $zone) }}"
                      class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @csrf
                    <div>
                        <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Prefix</label>
                        <input type="text" name="prefix" value="{{ $zone->code }}" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase font-mono"
                            oninput="this.value=this.value.toUpperCase()">
                    </div>
                    <div>
                        <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Mulai No.</label>
                        <input type="number" name="start_number" value="{{ $zone->parkingSlots->count() + 1 }}" min="1" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Jumlah</label>
                        <input type="number" name="count" value="10" min="1" max="200" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block mb-1 text-xs font-medium text-gray-700 dark:text-gray-300">Kendaraan</label>
                        <select name="vehicle_type"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="car">Mobil</option>
                            <option value="motorcycle">Motor</option>
                            <option value="truck">Truk</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                    <div class="col-span-2 sm:col-span-4">
                        <button type="submit"
                            class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-xs px-4 py-2">
                            Buat Slot
                        </button>
                    </div>
                </form>
            </details>
        </div>
    </div>
    @endforeach

    {{-- Add Zone Form --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tambah Zona Baru</h2>
        <form method="POST" action="{{ route('admin.locations.zones.store', $location) }}"
              class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @csrf
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Zona *</label>
                <input type="text" name="name" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="Zona A - Lantai 1">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kode *</label>
                <input type="text" name="code" required maxlength="10"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase font-mono"
                    placeholder="A"
                    oninput="this.value=this.value.toUpperCase()">
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kapasitas *</label>
                <input type="number" name="capacity" value="50" min="1" required
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>
            <div class="flex items-end">
                <button type="submit"
                    class="w-full text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-4 py-2.5">
                    Tambah Zona
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
