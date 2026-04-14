@extends('layouts.app')

@section('title', 'Edit Gate')
@section('header', 'Edit Gate: ' . $gate->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Edit Form --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informasi Gate</h2>
        <form method="POST" action="{{ route('admin.gates.update', $gate) }}" class="space-y-4">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Lokasi</label>
                    <input type="text" value="{{ $gate->location?->name }}" disabled
                        class="bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tipe Gate *</label>
                    <select name="type" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="entry" {{ $gate->type === 'entry' ? 'selected' : '' }}>Masuk (Entry)</option>
                        <option value="exit"  {{ $gate->type === 'exit'  ? 'selected' : '' }}>Keluar (Exit)</option>
                        <option value="both"  {{ $gate->type === 'both'  ? 'selected' : '' }}>Dua Arah</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Gate *</label>
                    <input type="text" name="name" value="{{ old('name', $gate->name) }}" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kode Gate *</label>
                    <input type="text" name="code" value="{{ old('code', $gate->code) }}" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white uppercase font-mono"
                        oninput="this.value=this.value.toUpperCase()">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Device ID</label>
                    <input type="text" name="device_id" value="{{ old('device_id', $gate->device_id) }}"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white font-mono">
                </div>
                <div class="flex items-center mt-6">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ $gate->is_active ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="is_active" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Gate Aktif</label>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.gates.index') }}"
                    class="text-gray-900 bg-white hover:bg-gray-100 border border-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600">
                    Kembali
                </a>
            </div>
        </form>
    </div>

    {{-- Assign Operator Today --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tugaskan Operator Hari Ini</h2>
        <form method="POST" action="{{ route('admin.gates.assign-operator', $gate) }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="lg:col-span-2">
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Operator *</label>
                    <select name="user_id" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="">-- Pilih Operator --</option>
                        @foreach($operators as $op)
                        <option value="{{ $op->id }}">{{ $op->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal *</label>
                    <input type="date" name="assigned_date" value="{{ today()->toDateString() }}" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div class="flex items-end">
                    <button type="submit"
                        class="w-full text-white bg-green-600 hover:bg-green-700 font-medium rounded-lg text-sm px-4 py-2.5">
                        Tugaskan
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Today Assignments DataTable --}}
    @if($todayAssignments->isNotEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Operator Bertugas Hari Ini</h2>
        </div>
        <table id="assignments-table" data-datatable data-per-page="10" data-paging="false">
            <thead>
                <tr>
                    <th>Operator</th>
                    <th>Tanggal</th>
                    <th>Shift Mulai</th>
                    <th>Shift Selesai</th>
                    <th>Status</th>
                    <th data-sortable="false" data-searchable="false">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($todayAssignments as $assignment)
                <tr>
                    <td class="font-medium text-gray-900 dark:text-white">{{ $assignment->user->name }}</td>
                    <td>{{ $assignment->assigned_date->format('d/m/Y') }}</td>
                    <td class="font-mono text-xs">{{ $assignment->shift_start ?? '-' }}</td>
                    <td class="font-mono text-xs">{{ $assignment->shift_end ?? '-' }}</td>
                    <td>
                        @if($assignment->is_active)
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">Aktif</span>
                        @else
                        <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded">Non-aktif</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.operator-gates.destroy', $assignment) }}"
                              onsubmit="return confirm('Lepas operator ini dari gate?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="font-medium text-red-600 dark:text-red-500 hover:underline text-xs">
                                Lepas
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

</div>
@endsection
