@extends('layouts.app')

@section('title', 'Riwayat Parkir')
@section('header', 'Riwayat Parkir')
@section('subheader', 'Semua riwayat parkir kendaraan Anda')

@section('content')

<div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden">
    <table id="history-table" data-datatable data-per-page="20">
        <thead>
            <tr>
                <th>Tiket</th>
                <th>Tanggal Masuk</th>
                <th>Lokasi</th>
                <th>Slot</th>
                <th>Durasi</th>
                <th>Tagihan</th>
                <th>Dibayar</th>
                <th>Metode</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sessions as $session)
            @php
                $sBadge = \App\Helpers\ParkingHelper::sessionStatusBadge($session->session_status);
                $pBadge = \App\Helpers\ParkingHelper::paymentStatusBadge($session->payment_status);
            @endphp
            <tr>
                <td class="font-mono text-xs text-gray-600 dark:text-gray-400">{{ $session->ticket_number }}</td>
                <td data-order="{{ $session->entry_time->timestamp }}" class="text-xs whitespace-nowrap">
                    {{ $session->entry_time->format('d/m/Y H:i') }}
                </td>
                <td class="text-xs">{{ $session->gateIn?->location?->name ?? '-' }}</td>
                <td class="font-mono text-xs font-bold text-blue-600 dark:text-blue-400">
                    {{ $session->parkingSlot?->slot_number ?? '-' }}
                </td>
                <td data-order="{{ $session->duration_minutes ?? 0 }}" class="text-xs">
                    {{ $session->duration_minutes
                        ? \App\Helpers\ParkingHelper::formatDuration($session->duration_minutes)
                        : '<span class="text-blue-600 animate-pulse">Aktif</span>' }}
                </td>
                <td data-order="{{ $session->amount_due }}" class="text-xs font-semibold">
                    {{ \App\Helpers\ParkingHelper::formatRupiah($session->amount_due) }}
                </td>
                <td data-order="{{ $session->amount_paid }}" class="text-xs font-semibold text-green-600 dark:text-green-400">
                    {{ \App\Helpers\ParkingHelper::formatRupiah($session->amount_paid) }}
                </td>
                <td class="text-xs">
                    @if($session->payments->isNotEmpty())
                    {{ strtoupper($session->payments->first()->payment_method) }}
                    @else
                    -
                    @endif
                </td>
                <td data-content="{{ $session->payment_status }}">
                    <span class="bg-{{ $pBadge['color'] }}-100 text-{{ $pBadge['color'] }}-800
                                 text-xs font-medium px-2 py-0.5 rounded
                                 dark:bg-{{ $pBadge['color'] }}-900 dark:text-{{ $pBadge['color'] }}-300">
                        {{ $pBadge['label'] }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
