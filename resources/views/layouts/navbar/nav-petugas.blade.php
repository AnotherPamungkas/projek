<aside class="w-64 min-h-screen bg-[#594DC0] text-white flex flex-col">

    <!-- Logo -->
    <div class="h-20 flex items-center px-6 border-b border-white/20">
        <div class="flex items-center gap-3">

            <!-- Logo Circle -->
            <div class="w-14 h-14 rounded-full flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/logo-bookboo.png') }}" alt="BookBoo Logo" class="w-14 h-14 object-contain">
            </div>

            <!-- Web Name -->
            <span class="text-lg font-semibold tracking-wide text-white">
                BookBoo
            </span>

        </div>
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-4 py-6 space-y-2 text-sm font-medium">

        <!-- Dashboard -->
        <a href="{{ route('petugas.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('petugas.dashboard') ?
           'bg-white text-[#594DC0] font-semibold' :
           'hover:bg-[#4C42A6]' }}">
            <x-heroicon-o-home class="w-5 h-5" />
            Dashboard
        </a>

        <!-- Data Kategori -->
        <a href="{{ route('petugas.data-kategori.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('petugas.data-kategori.*') ?
           'bg-white text-[#594DC0] font-semibold' :
           'hover:bg-[#4C42A6]' }}">
            <x-heroicon-o-tag class="w-5 h-5" />
            Data Kategori
        </a>

        <!-- Data Buku -->
        <a href="{{ route('petugas.data-buku.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('petugas.data-buku.*') ?
           'bg-white text-[#594DC0] font-semibold' :
           'hover:bg-[#4C42A6]' }}">
            <x-heroicon-o-book-open class="w-5 h-5" />
            Data Buku
        </a>

        <!-- Peminjaman -->
        <a href="{{ route('petugas.data-peminjaman.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('petugas.data-peminjaman.*') ?
           'bg-white text-[#594DC0] font-semibold' :
           'hover:bg-[#4C42A6]' }}">
            <x-heroicon-o-clipboard-document-list class="w-5 h-5" />
            Peminjaman
        </a>

        <!-- Validasi -->
        <a href="{{ route('petugas.validasi-peminjaman.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('petugas.validasi-peminjaman.*') ?
           'bg-white text-[#594DC0] font-semibold' :
           'hover:bg-[#4C42A6]' }}">
            <x-heroicon-o-check-badge class="w-5 h-5" />
            Validasi
        </a>

        <!-- Ulasan -->
        <a href="{{ route('petugas.data-ulasan.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('petugas.data-ulasan.*') ?
           'bg-white text-[#594DC0] font-semibold' :
           'hover:bg-[#4C42A6]' }}">
            <x-heroicon-o-star class="w-5 h-5" />
            Ulasan
        </a>

        <!-- Riwayat -->
        <a href="{{ route('petugas.riwayat-peminjaman.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('petugas.riwayat-peminjaman.*') ?
           'bg-white text-[#594DC0] font-semibold' :
           'hover:bg-[#4C42A6]' }}">
            <x-heroicon-o-document-text class="w-5 h-5" />
            Riwayat
        </a>

    </nav>

</aside>
