@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')
@section('header', 'Konfirmasi Pembayaran')

@section('content')

<div class="max-w-2xl mx-auto space-y-4">

    {{-- Vehicle Info --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Kendaraan</h2>
            @php $payBadge = \App\Helpers\ParkingHelper::paymentStatusBadge($session->payment_status); @endphp
            <span class="bg-{{ $payBadge['color'] }}-100 text-{{ $payBadge['color'] }}-800 text-sm font-medium px-3 py-1 rounded-full">
                {{ $payBadge['label'] }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500 dark:text-gray-400">Plat Nomor</p>
                <p class="font-mono text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $session->vehicle_plate }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-gray-400">No. Tiket</p>
                <p class="font-mono text-sm font-semibold text-gray-700 dark:text-gray-300 mt-1">{{ $session->ticket_number }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-gray-400">Waktu Masuk</p>
                <p class="font-semibold text-gray-900 dark:text-white">{{ $session->entry_time->format('d/m/Y H:i:s') }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-gray-400">Waktu Sekarang</p>
                <p class="font-semibold text-gray-900 dark:text-white" id="current-time">{{ now()->format('d/m/Y H:i:s') }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-gray-400">Durasi Parkir</p>
                <p class="font-semibold text-gray-900 dark:text-white">{{ \App\Helpers\ParkingHelper::formatDuration($duration) }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-gray-400">Slot</p>
                <p class="font-semibold text-gray-900 dark:text-white">{{ $session->parkingSlot?->slot_number ?? 'Tidak dicatat' }}</p>
            </div>
            @if($session->member)
            <div class="col-span-2">
                <p class="text-gray-500 dark:text-gray-400">Member</p>
                <p class="font-semibold text-blue-600 dark:text-blue-400">{{ $session->member->user->name }} ({{ $session->member->member_code }})</p>
                <p class="text-xs text-gray-500">Saldo: Rp {{ number_format($session->member->balance, 0, ',', '.') }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Tariff & Fee --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Rincian Biaya</h2>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Tarif</span>
                <span>{{ $session->tariff?->name ?? 'Tidak ada tarif' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Jam pertama</span>
                <span>Rp {{ number_format($session->tariff?->first_hour_rate ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Jam berikutnya</span>
                <span>Rp {{ number_format($session->tariff?->next_hour_rate ?? 0, 0, ',', '.') }}/jam</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Durasi</span>
                <span>{{ \App\Helpers\ParkingHelper::formatDuration($duration) }}</span>
            </div>
            <hr class="dark:border-gray-700">
            <div class="flex justify-between text-base font-bold text-gray-900 dark:text-white">
                <span>Total Tagihan</span>
                <span class="text-xl text-blue-700 dark:text-blue-400">Rp {{ number_format($fee, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Prepaid notice --}}
    @if($session->isPrepaidValid())
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-300 rounded-lg p-4">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-semibold text-green-800 dark:text-green-300">Sudah Prabayar ✓</p>
                <p class="text-sm text-green-700 dark:text-green-400">Berlaku sampai: {{ $session->prepaid_expires_at->format('H:i:s') }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('operator.exit.payment', $session) }}" class="mt-3">
            @csrf
            <input type="hidden" name="amount_paid" value="{{ $fee }}">
            <input type="hidden" name="payment_method" value="member_balance">
            <button type="submit" class="w-full text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-5 py-3">
                Buka Gate (Prabayar Valid)
            </button>
        </form>
    </div>
    @else
    {{-- Payment Form --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Proses Pembayaran</h2>

        <form method="POST" action="{{ route('operator.exit.payment', $session) }}" class="space-y-4">
            @csrf

            {{-- Payment method --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Metode Pembayaran</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach(['cash' => 'Tunai', 'qris' => 'QRIS', 'debit' => 'Debit', 'member_balance' => 'Saldo Member'] as $val => $label)
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="{{ $val }}" class="sr-only peer" {{ $val === 'cash' ? 'checked' : '' }}>
                        <div class="text-center p-2 border-2 rounded-lg text-xs font-medium border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 dark:border-gray-700 dark:peer-checked:border-blue-500 hover:border-blue-400 transition-colors">
                            {{ $label }}
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Amount --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah Diterima (Rp)</label>
                <input type="number" name="amount_paid" id="amount_paid" value="{{ $fee }}" min="{{ $fee }}" step="500"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    oninput="calcChange(this.value)">
            </div>

            {{-- Change --}}
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3 flex justify-between text-sm">
                <span class="text-gray-500 dark:text-gray-400">Kembalian</span>
                <span id="change-display" class="font-bold text-gray-900 dark:text-white">Rp 0</span>
            </div>

            {{-- Quick amounts --}}
            <div class="flex gap-2 flex-wrap">
                @foreach([5000, 10000, 20000, 50000, 100000] as $amount)
                <button type="button" onclick="setAmount({{ $amount }})"
                    class="text-xs px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-full dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-300">
                    Rp {{ number_format($amount, 0, ',', '.') }}
                </button>
                @endforeach
            </div>

            <button type="submit"
                class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3">
                Proses Pembayaran & Buka Gate
            </button>
        </form>
    </div>
    @endif

    <a href="{{ route('operator.exit.index') }}" class="block text-center text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400">
        ← Kembali ke Gate Keluar
    </a>
</div>

@endsection

@push('scripts')
<script>
const tagihan = {{ $fee }};

function calcChange(paid) {
    const change = Math.max(0, paid - tagihan);
    document.getElementById('change-display').textContent = 'Rp ' + Intl.NumberFormat('id-ID').format(change);
}

function setAmount(amount) {
    const input = document.getElementById('amount_paid');
    input.value = Math.max(tagihan, amount);
    calcChange(input.value);
}

// Live clock
setInterval(() => {
    document.getElementById('current-time').textContent = new Date().toLocaleString('id-ID');
}, 1000);
</script>
@endpush
