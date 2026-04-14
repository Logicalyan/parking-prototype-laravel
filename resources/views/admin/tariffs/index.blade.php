@extends('layouts.app')

@section('title', 'Tarif Parkir')
@section('header', 'Tarif Parkir')
@section('subheader', 'Kelola tarif parkir per lokasi dan jenis kendaraan')

@section('content')

<div class="flex justify-end mb-4">
    <a href="{{ route('admin.tariffs.create') }}"
        class="flex items-center text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700">
        <svg class="h-3.5 w-3.5 me-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
        </svg>
        Tambah Tarif
    </a>
</div>

<div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden">
    <table id="tariffs-table" data-datatable data-per-page="15">
        <thead>
            <tr>
                <th>Nama Tarif</th>
                <th>Lokasi</th>
                <th>Kendaraan</th>
                <th>Jam 1</th>
                <th>Jam Berikut</th>
                <th>Maks/Hari</th>
                <th>Berlaku</th>
                <th>Status</th>
                <th data-sortable="false" data-searchable="false">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tariffs as $tariff)
            @php
                $vColor = match($tariff->vehicle_type) {
                    'motorcycle' => 'yellow',
                    'car'        => 'blue',
                    'truck'      => 'orange',
                    default      => 'gray',
                };
                $vLabel = match($tariff->vehicle_type) {
                    'motorcycle' => 'Motor',
                    'car'        => 'Mobil',
                    'truck'      => 'Truk',
                    default      => 'Semua',
                };
            @endphp
            <tr>
                <td class="font-medium text-gray-900 dark:text-white">{{ $tariff->name }}</td>
                <td class="text-xs">{{ $tariff->location?->name ?? '-' }}</td>
                <td data-content="{{ $tariff->vehicle_type }}">
                    <span class="bg-{{ $vColor }}-100 text-{{ $vColor }}-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-{{ $vColor }}-900 dark:text-{{ $vColor }}-300">
                        {{ $vLabel }}
                    </span>
                </td>
                <td data-order="{{ $tariff->first_hour_rate }}" class="text-xs font-semibold">
                    Rp {{ number_format($tariff->first_hour_rate, 0, ',', '.') }}
                </td>
                <td data-order="{{ $tariff->next_hour_rate }}" class="text-xs font-semibold">
                    Rp {{ number_format($tariff->next_hour_rate, 0, ',', '.') }}
                </td>
                <td data-order="{{ $tariff->daily_max_rate }}" class="text-xs">
                    {{ $tariff->daily_max_rate > 0 ? 'Rp ' . number_format($tariff->daily_max_rate, 0, ',', '.') : '-' }}
                </td>
                <td data-order="{{ $tariff->valid_from->timestamp }}" class="text-xs">
                    {{ $tariff->valid_from->format('d/m/Y') }}
                    @if($tariff->valid_until)
                    – {{ $tariff->valid_until->format('d/m/Y') }}
                    @else
                    <span class="text-gray-400">– selamanya</span>
                    @endif
                </td>
                <td>
                    @if($tariff->is_active)
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Aktif</span>
                    @else
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">Non-aktif</span>
                    @endif
                </td>
                <td>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.tariffs.edit', $tariff) }}"
                            class="font-medium text-blue-600 dark:text-blue-500 hover:underline text-xs">Edit</a>
                        <form method="POST" action="{{ route('admin.tariffs.destroy', $tariff) }}"
                              onsubmit="return confirm('Hapus tarif ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="font-medium text-red-600 dark:text-red-500 hover:underline text-xs">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
