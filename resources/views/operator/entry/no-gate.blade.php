@extends('layouts.app')

@section('title', 'Tidak Ada Penugasan')
@section('header', 'Tidak Ada Penugasan Gate')

@section('content')
<div class="max-w-md mx-auto text-center py-12">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-yellow-100 dark:bg-yellow-900 mb-4">
        <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
    </div>
    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Belum Ada Penugasan</h2>
    <p class="text-gray-500 dark:text-gray-400 mb-4">Anda belum ditugaskan di gate manapun untuk hari ini. Hubungi admin untuk mendapatkan penugasan.</p>
    <a href="{{ route('login') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5">
        Keluar
    </a>
    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
</div>
@endsection
