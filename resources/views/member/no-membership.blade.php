@extends('layouts.app')

@section('title', 'Belum Terdaftar Member')
@section('header', 'Profil Member Tidak Ditemukan')

@section('content')
<div class="max-w-md mx-auto text-center py-16">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-yellow-100 dark:bg-yellow-900 mb-4">
        <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
    </div>
    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Profil Member Belum Dibuat</h2>
    <p class="text-gray-500 dark:text-gray-400 mb-6">
        Akun Anda belum memiliki profil member terdaftar. Hubungi Admin untuk mendaftarkan kendaraan Anda.
    </p>
    <p class="text-sm text-gray-400 dark:text-gray-500">
        Login sebagai: <span class="font-semibold">{{ auth()->user()->email }}</span>
    </p>
</div>
@endsection
