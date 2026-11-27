<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>BASICS</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#17383A] antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-[#9FC0BD]/25 px-4 py-10 sm:px-6">
            <div class="mb-7 text-center">
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-white p-2 text-[#0B3D42] shadow-sm ring-1 ring-[#0B3D42]/10">
                    <x-application-logo class="h-11" />
                </a>
                <p class="mt-4 text-sm text-[#0B3D42]/70">Pakaian esensial, untuk setiap hari.</p>
            </div>

            <div class="w-full max-w-md overflow-hidden rounded-3xl border border-[#0B3D42]/10 bg-white px-6 py-8 shadow-xl shadow-[#0B3D42]/5 sm:px-8">
                {{ $slot }}
            </div>
            <a href="{{ route('products.index') }}" class="mt-6 text-sm font-medium text-[#0B3D42]/70 transition hover:text-[#0B3D42]">Kembali ke katalog</a>
        </div>
    </body>
</html>
