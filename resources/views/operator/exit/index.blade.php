@extends('layouts.app')

@section('title', 'Gate Keluar')
@section('header', 'Gate Keluar')
@section('subheader', 'Gate: ' . $gate->name . ' · ' . $gate->location->name)

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Lookup Form --}}
    <div class="xl:col-span-1 space-y-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                <svg class="w-5 h-5 inline-block me-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Cek Kendaraan Keluar
            </h2>

            <form method="POST" action="{{ route('operator.exit.lookup') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Plat Nomor atau No. Tiket</label>
                    <input type="text" name="query" value="{{ old('query') }}"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 uppercase font-mono text-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                        placeholder="B 1234 ABC" required autofocus
                        oninput="this.value = this.value.toUpperCase()">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Bisa input plat nomor atau nomor tiket</p>
                </div>

                <button type="submit"
                    class="w-full text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-3">
                    <svg class="w-4 h-4 inline-block me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Cek Kendaraan
                </button>
            </form>
        </div>

        {{-- Info --}}
        <div class="bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-lg p-4 text-xs text-orange-700 dark:text-orange-400">
            <p class="font-semibold mb-1">Alur Gate Keluar:</p>
            <ol class="list-decimal list-inside space-y-1">
                <li>Input plat nomor / tiket</li>
                <li>Sistem kalkulasi durasi & tarif</li>
                <li>Proses pembayaran</li>
                <li>Gate terbuka otomatis</li>
            </ol>
        </div>
    </div>

    {{-- Recent Exits --}}
    <div class="xl:col-span-2">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Kendaraan Keluar Hari Ini</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Plat</th>
                            <th class="px-4 py-3">Keluar</th>
                            <th class="px-4 py-3">Durasi</th>
                            <th class="px-4 py-3">Dibayar</th>
                            <th class="px-4 py-3">Operator</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentExits as $session)
                        <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-4 py-3 font-bold text-gray-900 dark:text-white">{{ $session->vehicle_plate }}</td>
                            <td class="px-4 py-3">{{ $session->exit_time?->format('H:i:s') ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs">{{ \App\Helpers\ParkingHelper::formatDuration($session->duration_minutes ?? 0) }}</td>
                            <td class="px-4 py-3 font-semibold text-green-600">{{ \App\Helpers\ParkingHelper::formatRupiah($session->amount_paid) }}</td>
                            <td class="px-4 py-3 text-xs">{{ $session->operatorOut?->name ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada kendaraan keluar hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
