<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#4436BA]">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#F5F3FF] py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-8">

            {{-- ALERT --}}
            @if($terlambat > 0)
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl shadow-sm">
                Ada <strong>{{ $terlambat }}</strong> buku yang terlambat dikembalikan.
            </div>
            @endif

            {{-- WELCOME SECTION --}}
            <div class="bg-[#594DC0] rounded-3xl shadow-md p-8 text-white">

                <h3 class="text-2xl font-semibold mb-2">
                    Selamat Datang, {{ Auth::user()->nama }} 👋
                </h3>

                <p class="text-white/90 text-sm max-w-2xl">
                    Selamat datang di dashboard admin BookBoo.
                    Anda dapat memantau aktivitas peminjaman, mengelola data buku,
                    serta memastikan sistem perpustakaan berjalan dengan baik.
                </p>

            </div>


            {{-- KPI --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white rounded-3xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Total Buku</p>
                    <h3 class="text-3xl font-bold text-[#4436BA] mt-2">
                        {{ $totalBuku }}
                    </h3>
                </div>

                <div class="bg-white rounded-3xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Total User</p>
                    <h3 class="text-3xl font-bold text-[#4436BA] mt-2">
                        {{ $totalUser }}
                    </h3>
                </div>

                <div class="bg-white rounded-3xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Peminjaman Aktif</p>
                    <h3 class="text-3xl font-bold text-[#7E46CE] mt-2">
                        {{ $peminjamanAktif }}
                    </h3>
                </div>

                <div class="bg-white rounded-3xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Terlambat</p>
                    <h3 class="text-3xl font-bold text-red-600 mt-2">
                        {{ $terlambat }}
                    </h3>
                </div>

            </div>


            {{-- ACTIVITY --}}
            <div class="bg-white rounded-3xl shadow-sm p-8">
                <h3 class="text-lg font-semibold text-[#4436BA] mb-6">
                    Aktivitas Peminjaman Terbaru
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-sm text-gray-500 border-b border-gray-200">
                                <th class="pb-3">User</th>
                                <th class="pb-3">Buku</th>
                                <th class="pb-3">Jatuh Tempo</th>
                                <th class="pb-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestPeminjaman as $item)
                            <tr class="border-b border-gray-100 hover:bg-[#F5F3FF] transition">
                                <td class="py-4">{{ $item->peminjam->nama }}</td>
                                <td class="py-4">{{ $item->buku->judul_buku }}</td>
                                <td class="py-4">
                                    {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}
                                </td>
                                <td class="py-4">
                                    @if($item->tanggal_kembali)
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        Dikembalikan
                                    </span>
                                    @elseif($item->tanggal_jatuh_tempo < now()) <span
                                        class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                        Terlambat
                                        </span>
                                        @else
                                        <span class="px-3 py-1 text-xs rounded-full bg-[#EDE9FE] text-[#4436BA]">
                                            Dipinjam
                                        </span>
                                        @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-400">
                                    Belum ada aktivitas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


            {{-- QUICK ACTION --}}
            <div class="flex flex-wrap gap-4">

                <a href="{{ route('admin.data-buku.index') }}" class="px-6 py-3 bg-[#4436BA] hover:bg-[#7E46CE]
                          text-white rounded-2xl shadow-md transition">
                    Kelola Buku
                </a>

                <a href="{{ route('admin.data-kategori.index') }}" class="px-6 py-3 bg-[#4436BA] hover:bg-[#7E46CE]
                          text-white rounded-2xl shadow-md transition">
                    Kelola Kategori
                </a>

                <a href="{{ route('admin.riwayat-peminjaman') }}" class="px-6 py-3 bg-[#4436BA] hover:bg-[#7E46CE]
                          text-white rounded-2xl shadow-md transition">
                    Monitoring Peminjaman
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
