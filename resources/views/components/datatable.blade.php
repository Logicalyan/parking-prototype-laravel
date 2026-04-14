{{--
    components/datatable.blade.php
    ────────────────────────────────────────────────────────────────────────
    Thin wrapper that renders the outer card + an optional "Add" button,
    then yields the <table> slot.  The actual search, sort, and pagination
    are handled entirely by simple-datatables (JS) — no server-side forms.

    Usage:
    ────────────────────────────────────────────────────────────────────────
    @include('components.datatable', [
        'tableId'      => 'users-table',   // must match the <table id="">
        'addRoute'     => route('admin.users.create'),
        'addLabel'     => 'Tambah Pengguna',
    ])

    Inside the @section('content') that follows, put:

        <table id="users-table" data-datatable data-per-page="15">
            <thead> … </thead>
            <tbody> … </tbody>
        </table>

    Available props:
        $tableId   (string)           id of the <table> – informational only
        $addRoute  (string|null)      URL for the "Add" button; omit to hide
        $addLabel  (string)           Button label (default "Tambah")
        $cardClass (string)           Extra classes on the outer div
    ────────────────────────────────────────────────────────────────────────
--}}

@php
    $addRoute  = $addRoute  ?? null;
    $addLabel  = $addLabel  ?? 'Tambah';
    $cardClass = $cardClass ?? '';
@endphp

<div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden {{ $cardClass }}">

    {{-- Optional toolbar row for the "Add" button (sits above the table) --}}
    @if($addRoute)
    <div class="flex justify-end px-4 pt-4">
        <a href="{{ $addRoute }}"
            class="inline-flex items-center text-white bg-blue-700 hover:bg-blue-800
                   focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm
                   px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700">
            <svg class="h-3.5 w-3.5 me-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                      clip-rule="evenodd"/>
            </svg>
            {{ $addLabel }}
        </a>
    </div>
    @endif

    {{-- ── The <table> is slotted in via $slot (Blade component syntax)
            or rendered directly after @include — simple-datatables picks
            it up automatically because of the [data-datatable] attribute. ── --}}
    {{ $slot ?? '' }}

</div>
