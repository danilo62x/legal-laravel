{{-- Shared <head> contents + window.LE bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Jurídico — Processos & Prazos</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors legal/react src/data + stores).
    window.LE = {
        lawyers: @json(\App\Support\LeData::lawyers()),
        clients: @json(\App\Support\LeData::clients()),
        cases: @json(\App\Support\LeData::cases()),
        movements: @json(\App\Support\LeData::movements()),
        deadlines: @json(\App\Support\LeData::deadlines()),
        hearings: @json(\App\Support\LeData::hearings()),
        fees: @json(\App\Support\LeData::fees()),
        documents: @json(\App\Support\LeData::documents()),
        user: @json(session('user')),
    };
</script>
@stack('head')
