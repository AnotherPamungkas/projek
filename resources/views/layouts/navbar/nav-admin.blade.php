<div x-data="{ open: true }" class="flex">

    <!-- SIDEBAR -->
    <aside class="w-64 min-h-screen bg-[#7E46CE] text-white flex flex-col shadow-xl">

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

        <!-- MENU -->
        <nav class="flex-1 px-4 py-6 space-y-2 text-sm font-medium">

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#4436BA] transition">
                <x-heroicon-o-home class="w-5 h-5" />
                Dashboard
            </a>

            <!-- Data Peminjam -->
            <a href="{{ route('admin.data-peminjam.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#4436BA] transition">
                <x-heroicon-o-users class="w-5 h-5" />
                Data Peminjam
            </a>

            <!-- Data Petugas -->
            <a href="{{ route('admin.data-petugas.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#4436BA] transition">
                <x-heroicon-o-user-group class="w-5 h-5" />
                Data Petugas
            </a>

            <!-- Data Kategori -->
            <a href="{{ route('admin.data-kategori.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#4436BA] transition">
                <x-heroicon-o-tag class="w-5 h-5" />
                Data Kategori
            </a>

            <!-- Verifikasi Buku -->
            <a href="{{ route('admin.verifikasi-buku.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#4436BA] transition">
                <x-heroicon-o-check-badge class="w-5 h-5" />
                Verifikasi Buku
            </a>

            <!-- Data Buku -->
            <a href="{{ route('admin.data-buku.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#4436BA] transition">
                <x-heroicon-o-book-open class="w-5 h-5" />
                Data Buku
            </a>

            <!-- Data Ulasan -->
            <a href="{{ route('admin.data-ulasan.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#4436BA] transition">
                <x-heroicon-o-star class="w-5 h-5" />
                Data Ulasan
            </a>

            <!-- Riwayat Peminjaman -->
            <a href="{{ route('admin.riwayat-peminjaman') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#4436BA] transition">
                <x-heroicon-o-document-text class="w-5 h-5" />
                Riwayat Peminjaman
            </a>

        </nav>
    </aside>

</div>
