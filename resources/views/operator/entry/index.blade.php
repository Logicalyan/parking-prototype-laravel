@extends('layouts.app')

@section('title', 'Gate Masuk')
@section('header', 'Gate Masuk')
@section('subheader', 'Gate: ' . $gate->name . ' · ' . $gate->location->name)

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Check-in Form --}}
    <div class="xl:col-span-1">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                <svg class="w-5 h-5 inline-block me-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14"/>
                </svg>
                Kendaraan Masuk
            </h2>

            <form method="POST" action="{{ route('operator.entry.check-in') }}" class="space-y-4">
                @csrf

                {{-- Plate Number --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Plat Nomor *</label>
                    <input type="text" name="vehicle_plate" value="{{ old('vehicle_plate') }}"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 uppercase dark:bg-gray-700 dark:border-gray-600 dark:text-white font-mono text-lg tracking-widest"
                        placeholder="B 1234 ABC" required autofocus
                        oninput="this.value = this.value.toUpperCase()">
                </div>

                {{-- Vehicle Type --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis Kendaraan *</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach(['motorcycle' => ['🏍️', 'Motor'], 'car' => ['🚗', 'Mobil'], 'truck' => ['🚛', 'Truk']] as $val => [$icon, $label])
                        <label class="cursor-pointer">
                            <input type="radio" name="vehicle_type" value="{{ $val }}" class="sr-only peer" {{ old('vehicle_type', 'car') === $val ? 'checked' : '' }}>
                            <div class="text-center p-3 border-2 rounded-lg border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 dark:border-gray-700 dark:peer-checked:border-blue-500 dark:peer-checked:bg-blue-900/20 hover:border-blue-400 transition-colors">
                                <span class="text-2xl block mb-1">{{ $icon }}</span>
                                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ $label }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Slot (optional) --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Slot Parkir <span class="text-gray-400">(opsional)</span></label>
                    <select name="slot_id"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="">-- Tidak ditentukan --</option>
                        @foreach($availableSlots as $zoneName => $slots)
                        <optgroup label="{{ $zoneName }}">
                            @foreach($slots as $slot)
                            <option value="{{ $slot->id }}">{{ $slot->slot_number }}</option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center dark:bg-blue-600 dark:hover:bg-blue-700">
                    <svg class="w-4 h-4 inline-block me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Catat Masuk & Cetak Tiket
                </button>
            </form>
        </div>

        {{-- Info Card --}}
        <div class="mt-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
            <h3 class="text-sm font-semibold text-blue-800 dark:text-blue-300 mb-2">Info Gate Hari Ini</h3>
            <dl class="text-xs space-y-1 text-blue-700 dark:text-blue-400">
                <div class="flex justify-between"><dt>Gate</dt><dd class="font-semibold">{{ $gate->name }}</dd></div>
                <div class="flex justify-between"><dt>Lokasi</dt><dd class="font-semibold">{{ $gate->location->name }}</dd></div>
                <div class="flex justify-between"><dt>Operator</dt><dd class="font-semibold">{{ auth()->user()->name }}</dd></div>
                <div class="flex justify-between"><dt>Kendaraan masuk hari ini</dt><dd class="font-semibold">{{ $recentSessions->count() }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- Recent Sessions Table --}}
    <div class="xl:col-span-2">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Kendaraan Masuk Hari Ini</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Tiket</th>
                            <th class="px-4 py-3">Plat</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Masuk</th>
                            <th class="px-4 py-3">Slot</th>
                            <th class="px-4 py-3">Member</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSessions as $session)
                        @php $badge = \App\Helpers\ParkingHelper::sessionStatusBadge($session->session_status); @endphp
                        <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-4 py-3 font-mono text-xs">{{ $session->ticket_number }}</td>
                            <td class="px-4 py-3 font-bold text-gray-900 dark:text-white">{{ $session->vehicle_plate }}</td>
                            <td class="px-4 py-3">
                                {{ ['motorcycle' => '🏍️', 'car' => '🚗', 'truck' => '🚛'][$session->vehicle_type] ?? '' }}
                            </td>
                            <td class="px-4 py-3">{{ $session->entry_time->format('H:i:s') }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $session->parkingSlot?->slot_number ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs">{{ $session->member?->user?->name ?? 'Tamu' }}</td>
                            <td class="px-4 py-3">
                                <span class="bg-{{ $badge['color'] }}-100 text-{{ $badge['color'] }}-800 text-xs font-medium px-2 py-0.5 rounded">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada kendaraan masuk hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
