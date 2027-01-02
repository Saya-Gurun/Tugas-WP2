<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TEMUIN') · Sistem Barang Hilang dan Temuan Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7FAF3] text-[#1B2B17]">
    <x-public-navbar />
    <main class="min-h-[calc(100vh-12rem)]">
        @yield('content')
    </main>
    <x-public-footer />
    @stack('modals')
</body>
</html>
