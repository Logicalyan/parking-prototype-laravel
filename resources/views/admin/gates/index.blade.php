@extends('layouts.app')

@section('title', 'Manajemen Gate')
@section('header', 'Manajemen Gate')
@section('subheader', 'Daftar gate masuk dan keluar per lokasi')

@section('content')

<div class="flex justify-end mb-4">
    <a href="{{ route('admin.gates.create') }}"
        class="flex items-center text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700">
        <svg class="h-3.5 w-3.5 me-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
        </svg>
        Tambah Gate
    </a>
</div>

<div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden">
    <table id="gates-table" data-datatable data-per-page="15">
        <thead>
            <tr>
                <th>Nama Gate</th>
                <th>Kode</th>
                <th>Lokasi</th>
                <th>Tipe</th>
                <th>Device ID</th>
                <th>Status</th>
                <th data-sortable="false" data-searchable="false">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gates as $gate)
            @php
                $typeColor = match($gate->type) {
                    'entry' => 'blue',
                    'exit'  => 'red',
                    'both'  => 'purple',
                    default => 'gray',
                };
                $typeLabel = match($gate->type) {
                    'entry' => 'Masuk',
                    'exit'  => 'Keluar',
                    'both'  => 'Dua Arah',
                    default => $gate->type,
                };
            @endphp
            <tr>
                <td class="font-medium text-gray-900 dark:text-white">{{ $gate->name }}</td>
                <td class="font-mono text-xs">{{ $gate->code }}</td>
                <td class="text-xs">{{ $gate->location?->name ?? '-' }}</td>
                <td data-content="{{ $gate->type }}">
                    <span class="bg-{{ $typeColor }}-100 text-{{ $typeColor }}-800 text-xs font-medium
                                 px-2.5 py-0.5 rounded dark:bg-{{ $typeColor }}-900 dark:text-{{ $typeColor }}-300">
                        {{ $typeLabel }}
                    </span>
                </td>
                <td class="text-xs text-gray-500 dark:text-gray-400">{{ $gate->device_id ?? '-' }}</td>
                <td>
                    @if($gate->is_active)
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Aktif</span>
                    @else
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">Non-aktif</span>
                    @endif
                </td>
                <td>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.gates.edit', $gate) }}"
                            class="font-medium text-blue-600 dark:text-blue-500 hover:underline text-xs">Edit</a>
                        <form method="POST" action="{{ route('admin.gates.destroy', $gate) }}"
                              onsubmit="return confirm('Hapus gate ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="font-medium text-red-600 dark:text-red-500 hover:underline text-xs">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
