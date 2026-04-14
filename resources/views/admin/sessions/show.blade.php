@extends('layouts.app')

@section('title', 'Detail Sesi Parkir')
@section('header', 'Detail Sesi Parkir')
@section('subheader', $session->ticket_number)

@section('content')

<div class="max-w-4xl mx-auto space-y-4">

    {{-- Back --}}
    <a href="{{ route('admin.sessions.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white">
        <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Daftar Sesi
    </a>

    {{-- Status Banner --}}
    @php
        $sBadge = \App\Helpers\ParkingHelper::sessionStatusBadge($session->session_status);
        $pBadge = \App\Helpers\ParkingHelper::paymentStatusBadge($session->payment_status);
    @endphp
    <div class="flex flex-wrap gap-2 items-center">
        <span class="text-lg font-mono font-bold text-gray-900 dark:text-white">{{ $session->ticket_number }}</span>
        <span class="bg-{{ $sBadge['color'] }}-100 text-{{ $sBadge['color'] }}-800 text-sm font-medium px-3 py-1 rounded-full">{{ $sBadge['label'] }}</span>
        <span class="bg-{{ $pBadge['color'] }}-100 text-{{ $pBadge['color'] }}-800 text-sm font-medium px-3 py-1 rounded-full">{{ $pBadge['label'] }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Vehicle & Timing --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="font-semibold text-gray-900 dark:text-white mb-4 pb-2 border-b dark:border-gray-700">Kendaraan & Waktu</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Plat Nomor</dt>
                    <dd class="font-mono font-bold text-gray-900 dark:text-white text-base">{{ $session->vehicle_plate }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Jenis Kendaraan</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ ucfirst($session->vehicle_type) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Waktu Masuk</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->entry_time->format('d/m/Y H:i:s') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Waktu Keluar</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->exit_time?->format('d/m/Y H:i:s') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Durasi</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">
                        {{ $session->duration_minutes ? \App\Helpers\ParkingHelper::formatDuration($session->duration_minutes) : '-' }}
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Slot Parkir</dt>
                    <dd class="font-mono font-bold text-blue-600">{{ $session->parkingSlot?->slot_number ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Gate & Operator --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="font-semibold text-gray-900 dark:text-white mb-4 pb-2 border-b dark:border-gray-700">Gate & Operator</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Lokasi</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->gateIn?->location?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Gate Masuk</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->gateIn?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Gate Keluar</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->gateOut?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Operator Masuk</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->operatorIn?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Operator Keluar</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->operatorOut?->name ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Payment --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="font-semibold text-gray-900 dark:text-white mb-4 pb-2 border-b dark:border-gray-700">Pembayaran</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Tarif</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->tariff?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Tagihan</dt>
                    <dd class="font-bold text-gray-900 dark:text-white">{{ \App\Helpers\ParkingHelper::formatRupiah($session->amount_due) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Dibayar</dt>
                    <dd class="font-bold text-green-600">{{ \App\Helpers\ParkingHelper::formatRupiah($session->amount_paid) }}</dd>
                </div>
                @if($session->prepaid_at)
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Prabayar Pada</dt>
                    <dd>{{ $session->prepaid_at->format('H:i:s') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Batas Keluar</dt>
                    <dd class="text-orange-600 font-semibold">{{ $session->prepaid_expires_at?->format('H:i:s') }}</dd>
                </div>
                @endif
            </dl>

            {{-- Payment records --}}
            @if($session->payments->isNotEmpty())
            <div class="mt-4">
                <h3 class="text-xs font-semibold text-gray-500 uppercase mb-2">Riwayat Pembayaran</h3>
                @foreach($session->payments as $payment)
                <div class="flex items-center justify-between text-xs p-2 bg-gray-50 dark:bg-gray-700 rounded mb-1">
                    <div>
                        <span class="font-mono text-gray-600 dark:text-gray-400">{{ $payment->receipt_number }}</span>
                        <span class="ms-2 text-gray-500">{{ $payment->payment_method }}</span>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-gray-900 dark:text-white">{{ \App\Helpers\ParkingHelper::formatRupiah($payment->amount) }}</span>
                        <span class="block text-gray-400">{{ $payment->paid_at->format('H:i') }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Member Info --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="font-semibold text-gray-900 dark:text-white mb-4 pb-2 border-b dark:border-gray-700">Info Member</h2>
            @if($session->member)
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Nama</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">{{ $session->member->user->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Kode Member</dt>
                    <dd class="font-mono font-bold text-blue-600">{{ $session->member->member_code }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Kendaraan</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $session->member->vehicle_brand }} {{ $session->member->vehicle_color }}</dd>
                </div>
            </dl>
            @else
            <div class="flex items-center gap-3 text-gray-500 dark:text-gray-400">
                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <p class="text-sm">Kendaraan tamu (non-member)</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
