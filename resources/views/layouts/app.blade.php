<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Arunika Pascasarjana — Ideas in Motion, Graduate Studies. Portal resmi pendidikan tinggi pascasarjana jenjang Magister (S2) dan Doktor (S3).')">

    <title>@yield('title', 'Arunika Pascasarjana — Ideas in Motion')</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-warm-ivory font-sans text-deep-brown antialiased">
    <x-navbar />

    <main class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
