@extends('layouts.app')

@section('title', 'Lokasi Parkir')
@section('header', 'Lokasi & Zona Parkir')
@section('subheader', 'Kelola lokasi, zona, dan slot parkir')

@section('content')

<div class="flex justify-end mb-4">
    <a href="{{ route('admin.locations.create') }}"
        class="flex items-center text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700">
        <svg class="h-3.5 w-3.5 me-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
        </svg>
        Tambah Lokasi
    </a>
</div>

<div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden">
    <table id="locations-table" data-datatable data-per-page="15">
        <thead>
            <tr>
                <th>Nama Lokasi</th>
                <th>Kota</th>
                <th>Telepon</th>
                <th>Kapasitas</th>
                <th>Zona</th>
                <th>Gate</th>
                <th>Status</th>
                <th data-sortable="false" data-searchable="false">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($locations as $location)
            <tr>
                <td class="font-medium text-gray-900 dark:text-white">{{ $location->name }}</td>
                <td class="text-xs">{{ $location->city ?? '-' }}</td>
                <td class="text-xs">{{ $location->phone ?? '-' }}</td>
                <td data-order="{{ $location->total_capacity }}" class="text-xs font-semibold">
                    {{ number_format($location->total_capacity) }} slot
                </td>
                <td data-order="{{ $location->zones_count }}" class="text-xs">
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                        {{ $location->zones_count }} zona
                    </span>
                </td>
                <td data-order="{{ $location->gates_count }}" class="text-xs">
                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-0.5 rounded dark:bg-purple-900 dark:text-purple-300">
                        {{ $location->gates_count }} gate
                    </span>
                </td>
                <td>
                    @if($location->is_active)
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Aktif</span>
                    @else
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300">Non-aktif</span>
                    @endif
                </td>
                <td>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.locations.edit', $location) }}"
                            class="font-medium text-blue-600 dark:text-blue-500 hover:underline text-xs">
                            Kelola
                        </a>
                        <form method="POST" action="{{ route('admin.locations.destroy', $location) }}"
                              onsubmit="return confirm('Hapus lokasi ini?')">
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
