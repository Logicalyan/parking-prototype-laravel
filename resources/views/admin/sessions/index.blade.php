@extends('layouts.app')

@section('title', 'Sesi Parkir')
@section('header', 'Sesi Parkir')
@section('subheader', 'Semua catatan sesi parkir masuk dan keluar')

@section('content')

<div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden">
    <table id="sessions-table" data-datatable data-per-page="20">
        <thead>
            <tr>
                <th>Tiket</th>
                <th>Plat Nomor</th>
                <th>Gate Masuk</th>
                <th>Waktu Masuk</th>
                <th>Waktu Keluar</th>
                <th>Durasi</th>
                <th>Tagihan</th>
                <th>Pembayaran</th>
                <th>Sesi</th>
                <th>Member</th>
                <th data-sortable="false" data-searchable="false">Aksi</th>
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
                <td class="font-mono font-bold text-gray-900 dark:text-white">{{ $session->vehicle_plate }}</td>
                <td class="text-xs">{{ $session->gateIn?->name ?? '-' }}</td>
                <td data-order="{{ $session->entry_time->timestamp }}" class="text-xs whitespace-nowrap">{{ $session->entry_time->format('d/m/Y H:i') }}</td>
                <td data-order="{{ $session->exit_time?->timestamp ?? 0 }}" class="text-xs whitespace-nowrap">{{ $session->exit_time?->format('d/m/Y H:i') ?? '-' }}</td>
                <td data-order="{{ $session->duration_minutes ?? 0 }}" class="text-xs">{{ $session->duration_minutes ? \App\Helpers\ParkingHelper::formatDuration($session->duration_minutes) : '-' }}</td>
                <td data-order="{{ $session->amount_due }}" class="text-xs font-semibold">{{ \App\Helpers\ParkingHelper::formatRupiah($session->amount_due) }}</td>
                <td data-content="{{ $session->payment_status }}">
                    <span class="bg-{{ $pBadge['color'] }}-100 text-{{ $pBadge['color'] }}-800 text-xs font-medium px-2 py-0.5 rounded dark:bg-{{ $pBadge['color'] }}-900 dark:text-{{ $pBadge['color'] }}-300">{{ $pBadge['label'] }}</span>
                </td>
                <td data-content="{{ $session->session_status }}">
                    <span class="bg-{{ $sBadge['color'] }}-100 text-{{ $sBadge['color'] }}-800 text-xs font-medium px-2 py-0.5 rounded dark:bg-{{ $sBadge['color'] }}-900 dark:text-{{ $sBadge['color'] }}-300">{{ $sBadge['label'] }}</span>
                </td>
                <td class="text-xs">{{ $session->member?->user?->name ?? 'Tamu' }}</td>
                <td>
                    <a href="{{ route('admin.sessions.show', $session) }}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline text-xs">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
