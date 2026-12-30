<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(!empty($isHomePage))
        <style>html[data-home-restoring] body{visibility:hidden}html[data-home-restoring]{scroll-behavior:auto!important}</style>
        @vite(['resources/js/home-navigation.js'])
    @endif
    <meta name="description" content="{{ $metaDescription ?? 'Pelatihan profesional minyak, gas, keandalan aset, dan pemeliharaan peralatan industri.' }}">
    <title>{{ ($pageTitle ?? 'Pelatihan Industri') . ' — MIGAS Training' }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/jcp-migas-favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/jcp-migas-favicon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!empty($isHomePage))
        @vite(['resources/js/hero-cinematic.js'])
    @endif
    @livewireStyles
</head>
<body class="bg-white font-sans text-navy antialiased selection:bg-industrial/15 selection:text-navy">
    <x-header
        :is-home-page="$isHomePage ?? false"
        :reliability-category="$reliabilityCategory ?? ''"
        :service="$service ?? null"
    />

    @hasSection('content')
        @yield('content')
    @else
        {{ $slot ?? '' }}
    @endif

    <x-footer :is-home-page="$isHomePage ?? false" />
    @livewireScripts
</body>
</html>
