@extends('layouts.app')

@section('title', 'Dashboard Member')
@section('header', 'Dashboard Member')
@section('subheader', 'Selamat datang, ' . auth()->user()->name)

@section('content')

{{-- Active Session Alert --}}
@if($activeSession)
<div class="p-4 mb-6 border border-blue-300 rounded-lg bg-blue-50 dark:bg-blue-900/20 dark:border-blue-700">
    <div class="flex items-start gap-4">
        <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900 shrink-0">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-300 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
            </svg>
        </div>
        <div class="flex-1">
            <h3 class="font-bold text-blue-800 dark:text-blue-300">Kendaraan Sedang Parkir</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-2 text-sm">
                <div>
                    <p class="text-blue-600 dark:text-blue-400 text-xs">Plat Nomor</p>
                    <p class="font-mono font-bold text-blue-900 dark:text-white">{{ $activeSession->vehicle_plate }}</p>
                </div>
                <div>
                    <p class="text-blue-600 dark:text-blue-400 text-xs">Masuk</p>
                    <p class="font-semibold text-blue-900 dark:text-white">{{ $activeSession->entry_time->format('H:i') }}</p>
                </div>
                <div>
                    <p class="text-blue-600 dark:text-blue-400 text-xs">Lokasi</p>
                    <p class="font-semibold text-blue-900 dark:text-white">{{ $activeSession->gateIn?->location?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-blue-600 dark:text-blue-400 text-xs">Slot</p>
                    <p class="font-mono font-bold text-blue-900 dark:text-white">{{ $activeSession->parkingSlot?->slot_number ?? 'Tidak dicatat' }}</p>
                </div>
            </div>
            @if($activeSession->isPrepaidValid())
            <div class="mt-3 p-2 bg-green-100 dark:bg-green-900/30 rounded text-sm text-green-800 dark:text-green-300">
                ✅ <strong>Sudah prabayar.</strong> Batas keluar: {{ $activeSession->prepaid_expires_at->format('H:i:s') }}
            </div>
            @endif
        </div>
    </div>
</div>
@endif

{{-- Stats Row --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

    {{-- Member Card --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5 flex items-center gap-4">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900 shrink-0">
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kode Member</p>
            <p class="font-mono font-bold text-gray-900 dark:text-white text-lg">{{ $member->member_code }}</p>
            <p class="text-xs text-gray-500">{{ $member->vehicle_plate }}</p>
        </div>
    </div>

    {{-- Saldo --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5 flex items-center gap-4">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 dark:bg-green-900 shrink-0">
            <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Saldo Prabayar</p>
            <p class="font-bold text-green-600 dark:text-green-400 text-xl">Rp {{ number_format($member->balance, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-500">Bisa untuk prabayar parkir</p>
        </div>
    </div>

    {{-- This Month --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5 flex items-center gap-4">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900 shrink-0">
            <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Parkir Bulan Ini</p>
            <p class="font-bold text-gray-900 dark:text-white text-xl">{{ $totalVisitsThisMonth }}x</p>
            <p class="text-xs text-gray-500">{{ now()->format('F Y') }}</p>
        </div>
    </div>
</div>

{{-- Recent Sessions --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
    <div class="flex items-center justify-between p-4 border-b dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Parkir Terbaru</h2>
        <a href="{{ route('member.history') }}" class="text-sm text-blue-600 hover:underline">Lihat semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase text-gray-700 bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Slot</th>
                    <th class="px-4 py-3">Durasi</th>
                    <th class="px-4 py-3">Bayar</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentSessions as $session)
                @php $badge = \App\Helpers\ParkingHelper::sessionStatusBadge($session->session_status); @endphp
                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <td class="px-4 py-3 text-xs">{{ $session->entry_time->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-xs">{{ $session->gateIn?->location?->name ?? '-' }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $session->parkingSlot?->slot_number ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs">
                        {{ $session->duration_minutes ? \App\Helpers\ParkingHelper::formatDuration($session->duration_minutes) : 'Aktif' }}
                    </td>
                    <td class="px-4 py-3 font-semibold text-xs">
                        {{ \App\Helpers\ParkingHelper::formatRupiah($session->amount_paid) }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="bg-{{ $badge['color'] }}-100 text-{{ $badge['color'] }}-800 text-xs font-medium px-2 py-0.5 rounded">
                            {{ $badge['label'] }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada riwayat parkir.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
