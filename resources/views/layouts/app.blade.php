<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BookBoo') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

    </style>
</head>

<body class="font-sans antialiased bg-[#F5F3FF] text-gray-800">

    @auth

    {{-- ========================= --}}
    {{-- ADMIN & PETUGAS LAYOUT --}}
    {{-- ========================= --}}
    @if (in_array(Auth::user()->role, ['admin', 'petugas']))

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        @if (Auth::user()->role === 'admin')
        @include('layouts.navbar.nav-admin')
        @elseif (Auth::user()->role === 'petugas')
        @include('layouts.navbar.nav-petugas')
        @endif

        {{-- Content --}}
        <div class="flex-1 flex flex-col">

            {{-- MINI NAVBAR --}}
            <div class="h-16 bg-white border-b border-[#D6CCFF] flex items-center justify-between px-8 shadow-sm">

                <!-- Left: Page Title -->
                <div class="text-lg font-semibold text-[#6C5CE7]">
                    {{ config('app.name', 'BookBoo') }}
                </div>

                <!-- Right: User Dropdown -->
                <div class="flex items-center gap-6">

                    <!-- User Name -->
                    {{--  <div class="text-sm text-gray-600">
                        {{ Auth::user()->nama }}
                </div> --}}

                <!-- Profile -->
                <a href="{{ Auth::user()->role === 'admin'
    ? route('profil-admin.index')
    : route('profil-petugas.index') }}" class="flex items-center gap-2 text-[#6C5CE7] hover:text-[#5A4FCF] transition">

                    <x-heroicon-o-user-circle class="w-5 h-5" />
                    Profil
                </a>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 text-red-500 hover:text-red-600 transition">
                        <x-heroicon-o-arrow-right-on-rectangle class="w-5 h-5" />
                        Logout
                    </button>
                </form>

            </div>
        </div>

        {{-- CONTENT --}}
        <div class="p-10">
            @isset($header)
            <div class="mb-8">
                {{ $header }}
            </div>
            @endisset

            {{ $slot }}
        </div>

    </div>

    </div>

    {{-- ========================= --}}
    {{-- PEMINJAM LAYOUT --}}
    {{-- ========================= --}}
    @elseif (Auth::user()->role === 'peminjam')

    <div class="min-h-screen flex flex-col">

        {{-- Navbar --}}
        @include('layouts.navbar.nav-peminjam')

        {{-- Content --}}
        <main class="flex-1 p-8 lg:p-12">
            @isset($header)
            <div class="mb-8">
                {{ $header }}
            </div>
            @endisset

            {{ $slot }}
        </main>

    </div>

    @endif

    @endauth

</body>

</html>
