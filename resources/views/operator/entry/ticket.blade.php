@extends('layouts.app')

@section('title', 'Tiket Parkir')
@section('header', 'Tiket Parkir')

@section('content')

<div class="max-w-sm mx-auto">
    {{-- Printable Ticket --}}
    <div id="ticket" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden border-2 border-dashed border-gray-300 dark:border-gray-600">

        {{-- Header --}}
        <div class="bg-blue-700 text-white text-center p-4">
            <div class="flex items-center justify-center gap-2 mb-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                </svg>
                <span class="text-xl font-bold">ParkSys</span>
            </div>
            <p class="text-blue-200 text-sm">{{ $session->gateIn->location->name }}</p>
        </div>

        {{-- Ticket Body --}}
        <div class="p-5 space-y-3">

            {{-- Ticket Number --}}
            <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider">No. Tiket</p>
                <p class="font-mono text-lg font-bold text-gray-900 dark:text-white tracking-widest">{{ $session->ticket_number }}</p>
            </div>

            <hr class="border-dashed dark:border-gray-600">

            {{-- Plate --}}
            <div class="text-center">
                <p class="text-xs text-gray-500 mb-1">Plat Nomor</p>
                <div class="inline-block bg-yellow-100 border-2 border-gray-800 rounded px-6 py-2">
                    <span class="font-mono text-2xl font-extrabold text-gray-900 tracking-widest">{{ $session->vehicle_plate }}</span>
                </div>
            </div>

            <hr class="border-dashed dark:border-gray-600">

            {{-- Details --}}
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Jenis</span>
                    <span class="font-medium text-gray-900 dark:text-white">
                        {{ ['motorcycle' => 'Motor', 'car' => 'Mobil', 'truck' => 'Truk'][$session->vehicle_type] }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Waktu Masuk</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $session->entry_time->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Gate Masuk</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $session->gateIn->name }}</span>
                </div>
                @if($session->parkingSlot)
                <div class="flex justify-between">
                    <span class="text-gray-500">Slot Parkir</span>
                    <span class="font-bold text-blue-700 dark:text-blue-400 font-mono">{{ $session->parkingSlot->slot_number }}</span>
                </div>
                @endif
                @if($session->member)
                <div class="flex justify-between">
                    <span class="text-gray-500">Member</span>
                    <span class="font-medium text-green-700 dark:text-green-400">{{ $session->member->member_code }}</span>
                </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-gray-500">Operator</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $session->operatorIn->name }}</span>
                </div>
            </div>

            <hr class="border-dashed dark:border-gray-600">

            {{-- Tariff info --}}
            @if($session->tariff)
            <div class="bg-gray-50 dark:bg-gray-700 rounded p-3 text-xs text-center text-gray-500 dark:text-gray-400">
                <p>{{ $session->tariff->name }}</p>
                <p>Tarif: Rp {{ number_format($session->tariff->first_hour_rate, 0, ',', '.') }} / jam pertama</p>
            </div>
            @endif

            {{-- Warning --}}
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded p-3 text-xs text-center text-yellow-800 dark:text-yellow-300">
                ⚠️ Simpan tiket ini. Kehilangan tiket dikenakan biaya tambahan.
            </div>
        </div>

        {{-- Footer --}}
        <div class="bg-gray-50 dark:bg-gray-700 text-center p-3 text-xs text-gray-500 dark:text-gray-400">
            Dicetak: {{ now()->format('d/m/Y H:i:s') }}
        </div>
    </div>

    {{-- Actions --}}
    <div class="mt-4 flex gap-3">
        <button onclick="window.print()"
            class="flex-1 text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            🖨️ Cetak Tiket
        </button>
        <a href="{{ route('operator.entry.index') }}"
            class="flex-1 text-gray-900 bg-white hover:bg-gray-100 border border-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700">
            ← Kendaraan Berikutnya
        </a>
    </div>
</div>

@endsection

@push('styles')
<style>
@media print {
    body * { visibility: hidden; }
    #ticket, #ticket * { visibility: visible; }
    #ticket { position: absolute; left: 0; top: 0; width: 100%; border: none !important; }
    .bg-blue-700 { background-color: #1d4ed8 !important; -webkit-print-color-adjust: exact; }
}
</style>
@endpush
