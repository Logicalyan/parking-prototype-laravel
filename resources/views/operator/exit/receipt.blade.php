@extends('layouts.app')

@section('title', 'Struk Pembayaran')
@section('header', 'Struk Pembayaran')

@section('content')

<div class="max-w-sm mx-auto">
    <div id="receipt" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700">

        {{-- Header --}}
        <div class="bg-green-600 text-white text-center p-4">
            <svg class="w-10 h-10 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-xl font-bold">Pembayaran Berhasil</p>
            <p class="text-green-200 text-sm mt-1">Gate Terbuka</p>
        </div>

        <div class="p-5 space-y-3">

            {{-- Plate --}}
            <div class="text-center py-2">
                <div class="inline-block bg-yellow-100 border-2 border-gray-800 rounded px-6 py-2">
                    <span class="font-mono text-2xl font-extrabold text-gray-900 tracking-widest">{{ $session->vehicle_plate }}</span>
                </div>
            </div>

            <hr class="border-dashed dark:border-gray-600">

            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">No. Tiket</span>
                    <span class="font-mono text-xs font-semibold">{{ $session->ticket_number }}</span>
                </div>
                @if($session->payments->isNotEmpty())
                <div class="flex justify-between">
                    <span class="text-gray-500">No. Struk</span>
                    <span class="font-mono text-xs">{{ $session->payments->first()->receipt_number }}</span>
                </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-gray-500">Masuk</span>
                    <span>{{ $session->entry_time->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Keluar</span>
                    <span>{{ $session->exit_time?->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Durasi</span>
                    <span class="font-semibold">{{ \App\Helpers\ParkingHelper::formatDuration($session->duration_minutes ?? 0) }}</span>
                </div>
                @if($session->parkingSlot)
                <div class="flex justify-between">
                    <span class="text-gray-500">Slot</span>
                    <span class="font-mono font-bold text-blue-600">{{ $session->parkingSlot->slot_number }}</span>
                </div>
                @endif
            </div>

            <hr class="border-dashed dark:border-gray-600">

            {{-- Payment Summary --}}
            @if($session->payments->isNotEmpty())
            @php $payment = $session->payments->first(); @endphp
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Metode</span>
                    <span class="font-medium">{{ strtoupper($payment->payment_method) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Diterima</span>
                    <span>Rp {{ number_format($session->amount_paid, 0, ',', '.') }}</span>
                </div>
                @if($payment->change_given > 0)
                <div class="flex justify-between font-bold text-green-700">
                    <span>Kembalian</span>
                    <span>Rp {{ number_format($payment->change_given, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>

            <hr class="border-dashed dark:border-gray-600">
            @endif

            <div class="flex justify-between text-base font-extrabold text-gray-900 dark:text-white">
                <span>Total Dibayar</span>
                <span class="text-green-600 text-xl">Rp {{ number_format($session->amount_paid, 0, ',', '.') }}</span>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 rounded p-3 text-xs text-center text-gray-500 dark:text-gray-400">
                Terima kasih telah menggunakan layanan kami.<br>
                Operator: {{ auth()->user()->name }}
            </div>
        </div>

        <div class="bg-gray-50 dark:bg-gray-700 text-center p-3 text-xs text-gray-500 dark:text-gray-400">
            {{ now()->format('d/m/Y H:i:s') }}
        </div>
    </div>

    {{-- Actions --}}
    <div class="mt-4 flex gap-3">
        <button onclick="window.print()"
            class="flex-1 text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            🖨️ Cetak Struk
        </button>
        <a href="{{ route('operator.exit.index') }}"
            class="flex-1 text-gray-900 bg-white hover:bg-gray-100 border border-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-800 dark:text-white dark:border-gray-600">
            ← Kendaraan Berikutnya
        </a>
    </div>
</div>

@endsection

@push('styles')
<style>
@media print {
    body * { visibility: hidden; }
    #receipt, #receipt * { visibility: visible; }
    #receipt { position: absolute; left: 0; top: 0; width: 100%; border: none !important; }
    .bg-green-600 { background-color: #16a34a !important; -webkit-print-color-adjust: exact; }
}
</style>
@endpush
