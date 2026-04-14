@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header', 'Manajemen Pengguna')
@section('subheader', 'Kelola akun Admin, Operator, dan Member')

@section('content')

{{-- ───────────────────────────────────────────────────────────────────────
     PENTING: Tidak ada server-side search/filter di sini.
     simple-datatables menangani search, sort, dan pagination di sisi klien.
     Controller cukup mengembalikan ->get() (semua data).
     ─────────────────────────────────────────────────────────────────────── --}}

<div class="flex justify-end mb-4">
    <a href="{{ route('admin.users.create') }}"
        class="inline-flex items-center text-white bg-blue-700 hover:bg-blue-800
               focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm
               px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700">
        <svg class="h-3.5 w-3.5 me-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                  d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                  clip-rule="evenodd"/>
        </svg>
        Tambah Pengguna
    </a>
</div>

{{-- Card wrapper — simple-datatables akan inject .datatable-top (search + per-page)
     dan .datatable-bottom (info + pagination) DI LUAR <table> secara otomatis.  --}}
<div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden">

    {{-- [data-datatable]  → diinisialisasi otomatis oleh resources/js/datatable.js
         [data-per-page]   → override jumlah baris default (opsional)               --}}
    <table id="users-table" data-datatable data-per-page="15">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Role</th>
                <th>Status</th>
                {{-- data-order membuat simple-datatables sort by Unix timestamp,
                     bukan string "dd/mm/yyyy"                                  --}}
                <th>Dibuat</th>
                {{-- Kolom Aksi: nonaktifkan sort & search agar tidak mengacaukan --}}
                <th data-sortable="false" data-searchable="false">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            @php
                $roleColor = match($user->role) {
                    'admin'    => 'purple',
                    'operator' => 'blue',
                    'member'   => 'green',
                    default    => 'gray',
                };
            @endphp
            <tr>
                <td class="font-medium text-gray-900 dark:text-white">
                    {{ $user->name }}
                </td>

                <td>{{ $user->email }}</td>

                <td>{{ $user->phone ?? '-' }}</td>

                {{-- data-content → nilai yang dipakai simple-datatables untuk
                     search & sort (bukan isi HTML badge)                       --}}
                <td data-content="{{ $user->role }}">
                    <span class="bg-{{ $roleColor }}-100 text-{{ $roleColor }}-800
                                 text-xs font-medium px-2.5 py-0.5 rounded
                                 dark:bg-{{ $roleColor }}-900 dark:text-{{ $roleColor }}-300">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>

                <td data-content="{{ $user->is_active ? 'aktif' : 'nonaktif' }}">
                    @if($user->is_active)
                    <span class="bg-green-100 text-green-800 text-xs font-medium
                                 px-2.5 py-0.5 rounded
                                 dark:bg-green-900 dark:text-green-300">Aktif</span>
                    @else
                    <span class="bg-red-100 text-red-800 text-xs font-medium
                                 px-2.5 py-0.5 rounded
                                 dark:bg-red-900 dark:text-red-300">Non-aktif</span>
                    @endif
                </td>

                {{-- data-order = Unix timestamp → sort kronologis yang benar --}}
                <td data-order="{{ $user->created_at->timestamp }}">
                    {{ $user->created_at->format('d/m/Y') }}
                </td>

                <td>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.users.edit', $user) }}"
                            class="font-medium text-blue-600 dark:text-blue-500 hover:underline text-xs">
                            Edit
                        </a>
                        @if($user->id !== auth()->id())
                        <form method="POST"
                              action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="font-medium text-red-600 dark:text-red-500 hover:underline text-xs">
                                Hapus
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>{{-- /card --}}

@endsection
