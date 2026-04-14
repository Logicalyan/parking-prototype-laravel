@extends('layouts.app')

@section('title', 'Edit Tarif')
@section('header', 'Edit Tarif: ' . $tariff->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form method="POST" action="{{ route('admin.tariffs.update', $tariff) }}" class="space-y-4">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Lokasi</label>
                    <input type="text" value="{{ $tariff->location?->name }}" disabled
                        class="bg-gray-100 border border-gray-300 text-gray-500 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Tarif *</label>
                    <input type="text" name="name" value="{{ old('name', $tariff->name) }}" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis Kendaraan *</label>
                    <select name="vehicle_type" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @foreach(['car' => 'Mobil', 'motorcycle' => 'Motor', 'truck' => 'Truk', 'all' => 'Semua'] as $val => $label)
                        <option value="{{ $val }}" {{ old('vehicle_type', $tariff->vehicle_type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tipe Durasi *</label>
                    <select name="duration_type" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @foreach(['hourly' => 'Per Jam', 'daily' => 'Per Hari', 'both' => 'Keduanya'] as $val => $label)
                        <option value="{{ $val }}" {{ old('duration_type', $tariff->duration_type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jam Pertama (Rp) *</label>
                    <input type="number" name="first_hour_rate" value="{{ old('first_hour_rate', $tariff->first_hour_rate) }}" min="0" step="500" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jam Berikutnya (Rp) *</label>
                    <input type="number" name="next_hour_rate" value="{{ old('next_hour_rate', $tariff->next_hour_rate) }}" min="0" step="500" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Maks/Hari (Rp)</label>
                    <input type="number" name="daily_max_rate" value="{{ old('daily_max_rate', $tariff->daily_max_rate) }}" min="0" step="500"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Gratis Pertama (menit) *</label>
                    <input type="number" name="grace_period_minutes" value="{{ old('grace_period_minutes', $tariff->grace_period_minutes) }}" min="0" max="60" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Batas Keluar Prabayar (menit) *</label>
                    <input type="number" name="prepaid_grace_minutes" value="{{ old('prepaid_grace_minutes', $tariff->prepaid_grace_minutes) }}" min="5" max="60" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Berlaku Mulai *</label>
                    <input type="date" name="valid_from" value="{{ old('valid_from', $tariff->valid_from->toDateString()) }}" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Berlaku Sampai</label>
                    <input type="date" name="valid_until" value="{{ old('valid_until', $tariff->valid_until?->toDateString()) }}"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>

            <div class="flex items-center mt-2">
                <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $tariff->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                <label for="is_active" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Tarif Aktif</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.tariffs.index') }}"
                    class="text-gray-900 bg-white hover:bg-gray-100 border border-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
