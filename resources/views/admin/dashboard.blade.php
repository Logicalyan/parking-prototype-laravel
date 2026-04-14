@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard')
@section('subheader', 'Ringkasan sistem parkir hari ini')

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    {{-- Today Revenue --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex items-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 dark:bg-green-900 me-4 shrink-0">
            <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Pendapatan Hari Ini</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($summary['today_revenue'], 0, ',', '.') }}</p>
            @php
                $change = \App\Helpers\ParkingHelper::percentageChange($summary['yesterday_revenue'], $summary['today_revenue']);
            @endphp
            <span class="text-xs {{ $change >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ $change >= 0 ? '↑' : '↓' }} {{ abs($change) }}% vs kemarin
            </span>
        </div>
    </div>

    {{-- Active Sessions --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex items-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900 me-4 shrink-0">
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kendaraan di Dalam</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ number_format($summary['active_sessions']) }}</p>
            <p class="text-xs text-gray-500">{{ $summary['today_sessions'] }} masuk hari ini</p>
        </div>
    </div>

    {{-- Today Entry / Exit --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex items-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900 me-4 shrink-0">
            <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Transaksi Hari Ini</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ number_format($summary['today_exit']) }}</p>
            <p class="text-xs text-gray-500">selesai dari {{ $summary['today_entry'] }} masuk</p>
        </div>
    </div>

    {{-- Month Revenue --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex items-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-yellow-100 dark:bg-yellow-900 me-4 shrink-0">
            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Pendapatan Bulan Ini</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($summary['month_revenue'], 0, ',', '.') }}</p>
            <p class="text-xs text-gray-500">{{ now()->format('F Y') }}</p>
        </div>
    </div>
</div>

{{-- Chart + Recent Sessions --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

    {{-- Revenue Chart (7 days) --}}
    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Pendapatan 7 Hari Terakhir</h2>
        </div>
        <canvas id="revenueChart" height="120"></canvas>
    </div>

    {{-- Top Plates --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Plat Paling Sering (30 Hari)</h2>
        <div class="space-y-3">
            @forelse($topPlates as $plate)
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-mono font-bold bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                    {{ $plate->vehicle_plate }}
                </span>
                <div class="flex items-center gap-2">
                    <div class="w-24 bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, ($plate->total_visits / ($topPlates->max('total_visits') ?: 1)) * 100) }}%"></div>
                    </div>
                    <span class="text-sm font-medium text-gray-900 dark:text-white w-6 text-right">{{ $plate->total_visits }}x</span>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Sessions Table --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow">
    <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Sesi Parkir Terbaru Hari Ini</h2>
        <a href="{{ route('admin.sessions.index') }}" class="text-sm text-blue-600 hover:underline dark:text-blue-500">Lihat semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-4 py-3">Tiket</th>
                    <th class="px-4 py-3">Plat Nomor</th>
                    <th class="px-4 py-3">Gate Masuk</th>
                    <th class="px-4 py-3">Waktu Masuk</th>
                    <th class="px-4 py-3">Member</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentSessions as $session)
                @php $badge = \App\Helpers\ParkingHelper::sessionStatusBadge($session->session_status); @endphp
                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <td class="px-4 py-3 font-mono text-xs">{{ $session->ticket_number }}</td>
                    <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white">{{ $session->vehicle_plate }}</td>
                    <td class="px-4 py-3">{{ $session->gateIn?->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $session->entry_time->format('H:i') }}</td>
                    <td class="px-4 py-3">{{ $session->member?->user?->name ?? 'Tamu' }}</td>
                    <td class="px-4 py-3">
                        <span class="bg-{{ $badge['color'] }}-100 text-{{ $badge['color'] }}-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-{{ $badge['color'] }}-900 dark:text-{{ $badge['color'] }}-300">
                            {{ $badge['label'] }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada sesi hari ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('revenueChart');
const labels = @json($dailyRevenue->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('D, d M')));
const data   = @json($dailyRevenue->pluck('total'));

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: data,
            backgroundColor: 'rgba(59, 130, 246, 0.6)',
            borderColor: 'rgba(59, 130, 246, 1)',
            borderWidth: 1,
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: (v) => 'Rp ' + Intl.NumberFormat('id-ID').format(v)
                }
            }
        }
    }
});
</script>
@endpush
