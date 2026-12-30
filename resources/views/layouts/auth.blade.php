<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Akses akun peserta MIGAS Training untuk pendaftaran, pembelajaran, jadwal, dan sertifikat.">
    <title>{{ trim($__env->yieldContent('auth_form_title', 'Akun Peserta')) }} — MIGAS Training</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/jcp-migas-favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/jcp-migas-favicon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-[#f4f7fb] font-sans text-navy antialiased selection:bg-industrial/15 selection:text-navy">
    @yield('content')
    @livewireScripts
</body>
</html>
