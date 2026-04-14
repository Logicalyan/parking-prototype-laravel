@extends('layouts.app')

@section('title', 'Statistik Parkir')
@section('header', 'Statistik Parkir')
@section('subheader', 'Analisis pendapatan dan performa sistem')

@section('content')

{{-- Date Filter --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
    <form method="GET" class="flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dari Tanggal</label>
            <input type="date" name="from" value="{{ $from }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sampai Tanggal</label>
            <input type="date" name="to" value="{{ $to }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>
        <button type="submit"
            class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2.5">
            Terapkan Filter
        </button>
        <a href="{{ route('admin.statistics.export', ['from' => $from, 'to' => $to]) }}"
            class="text-gray-900 bg-white hover:bg-gray-100 border border-gray-300 font-medium rounded-lg text-sm px-4 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600">
            ⬇ Export CSV
        </a>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Total Pendapatan</p>
        <p class="text-2xl font-bold text-green-600 mt-1">Rp {{ number_format($total_revenue, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $from }} s/d {{ $to }}</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Pendapatan Tertinggi</p>
        @if($highest_date)
        <p class="text-2xl font-bold text-blue-600 mt-1">Rp {{ number_format($highest_date->total, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($highest_date->date)->translatedFormat('l, d F Y') }}</p>
        @else
        <p class="text-gray-400 mt-2">Tidak ada data</p>
        @endif
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Pendapatan Terendah</p>
        @if($lowest_date)
        <p class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($lowest_date->total, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($lowest_date->date)->translatedFormat('l, d F Y') }}</p>
        @else
        <p class="text-gray-400 mt-2">Tidak ada data</p>
        @endif
    </div>
</div>

{{-- Daily Revenue Chart --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Grafik Pendapatan Harian</h2>
    <canvas id="dailyChart" height="80"></canvas>
</div>

{{-- Weekly Average + Tables Row --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">

    {{-- Average per Weekday --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Rata-rata Pendapatan per Hari dalam Seminggu</h2>
        @if($avg_per_weekday->isEmpty())
        <p class="text-sm text-gray-400">Tidak ada data.</p>
        @else
        <div class="space-y-3">
            @php $maxAvg = $avg_per_weekday->max('avg_revenue') ?: 1; @endphp
            @foreach($avg_per_weekday as $day)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-700 dark:text-gray-300">{{ $day->day_name }}</span>
                    <span class="font-semibold text-gray-900 dark:text-white">Rp {{ number_format($day->avg_revenue, 0, ',', '.') }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($day->avg_revenue / $maxAvg) * 100 }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Top Entry Operators --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Top Operator – Gate Masuk</h2>
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase text-gray-700 dark:text-gray-400 border-b dark:border-gray-700">
                <tr><th class="pb-2">Operator</th><th class="pb-2 text-right">Kendaraan</th></tr>
            </thead>
            <tbody>
                @forelse($top_entry_operators as $i => $row)
                <tr class="border-b dark:border-gray-700">
                    <td class="py-2">
                        <span class="inline-flex items-center justify-center w-5 h-5 me-2 text-xs font-bold rounded-full
                            {{ $i === 0 ? 'bg-yellow-400 text-yellow-900' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400' }}">
                            {{ $i + 1 }}
                        </span>
                        {{ $row->operatorIn?->name ?? 'Tidak diketahui' }}
                    </td>
                    <td class="py-2 text-right font-bold text-gray-900 dark:text-white">{{ number_format($row->total_handled) }}</td>
                </tr>
                @empty
                <tr><td colspan="2" class="py-4 text-center text-gray-400">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Plate Statistics Row --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

    {{-- Most Frequent Plates --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Plat Paling Sering Masuk</h2>
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase text-gray-700 dark:text-gray-400 border-b dark:border-gray-700">
                <tr><th class="pb-2">Plat Nomor</th><th class="pb-2 text-right">Kunjungan</th></tr>
            </thead>
            <tbody>
                @forelse($most_frequent_plates as $plate)
                <tr class="border-b dark:border-gray-700">
                    <td class="py-2 font-mono font-bold text-gray-900 dark:text-white">{{ $plate->vehicle_plate }}</td>
                    <td class="py-2 text-right font-semibold">{{ $plate->total_visits }}x</td>
                </tr>
                @empty
                <tr><td colspan="2" class="py-4 text-center text-gray-400">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Longest Parking --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Plat dengan Durasi Parkir Terlama</h2>
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase text-gray-700 dark:text-gray-400 border-b dark:border-gray-700">
                <tr><th class="pb-2">Plat Nomor</th><th class="pb-2 text-right">Total Durasi</th><th class="pb-2 text-right">Kunjungan</th></tr>
            </thead>
            <tbody>
                @forelse($longest_parking as $plate)
                <tr class="border-b dark:border-gray-700">
                    <td class="py-2 font-mono font-bold text-gray-900 dark:text-white">{{ $plate->vehicle_plate }}</td>
                    <td class="py-2 text-right text-xs">{{ \App\Helpers\ParkingHelper::formatDuration($plate->total_minutes) }}</td>
                    <td class="py-2 text-right font-semibold">{{ $plate->visits }}x</td>
                </tr>
                @empty
                <tr><td colspan="3" class="py-4 text-center text-gray-400">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const labels = @json($daily_revenue->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m')));
const data   = @json($daily_revenue->pluck('total'));

new Chart(document.getElementById('dailyChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data,
            borderColor: 'rgba(59, 130, 246, 1)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.3,
            pointBackgroundColor: 'rgba(59, 130, 246, 1)',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + Intl.NumberFormat('id-ID').format(v) }
            }
        }
    }
});
</script>
@endpush
