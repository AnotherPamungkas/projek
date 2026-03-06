<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- BANNER GREETING -->
<div class="w-full rounded-2xl overflow-hidden shadow-md">
    <img src="{{ asset('images/banner.jpeg') }}"
         alt="Banner"
         class="w-full h-auto object-cover">
</div>

        <!-- Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#4436BA]">
                <p class="text-sm text-gray-500">Buku Aktif</p>
                <p class="text-3xl font-bold text-[#4436BA] mt-2">
                    {{ $bukuAktif }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#7E46CE]">
                <p class="text-sm text-gray-500">Hampir Jatuh Tempo</p>
                <p class="text-3xl font-bold text-[#7E46CE] mt-2">
                    {{ $hampirJatuhTempo }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#594DC0]">
                <p class="text-sm text-gray-500">Total Riwayat</p>
                <p class="text-3xl font-bold text-[#4436BA] mt-2">
                    {{ $totalRiwayat }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-red-500">
                <p class="text-sm text-gray-500">Total Denda</p>
                <p class="text-3xl font-bold text-red-500 mt-2">
                    Rp {{ number_format($totalDenda, 0, ',', '.') }}
                </p>

                @if($totalDenda > 0)
                <p class="text-xs text-red-500 mt-1">
                    {{ $dendaBelumBayar->count() }} buku memiliki denda
                </p>
                @endif
            </div>

        </div>

        <!-- Buku Sedang Dipinjam -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-semibold text-lg text-[#4436BA] mb-4">
                Buku Sedang Dipinjam
            </h3>

            <div class="space-y-4">
                @forelse($bukuDipinjam as $pinjam)
                <div class="flex items-center justify-between border border-[#7E46CE]/20 rounded-xl p-4 hover:shadow-md transition">
                    <div>
                        <p class="font-semibold">
                            {{ $pinjam->buku->judul_buku }}
                        </p>
                        <p class="text-sm text-gray-500">
                            Jatuh tempo:
                            {{ \Carbon\Carbon::parse($pinjam->tanggal_jatuh_tempo)->format('d M Y') }}
                        </p>
                    </div>

                    @php
                        $hariIni = \Carbon\Carbon::now()->startOfDay();
                        $jatuhTempo = \Carbon\Carbon::parse($pinjam->tanggal_jatuh_tempo)->startOfDay();
                        $sisaHari = $hariIni->diffInDays($jatuhTempo, false);
                    @endphp

                    @if($sisaHari < 0)
                        <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-600 font-medium">
                            Terlambat {{ abs($sisaHari) }} Hari
                        </span>
                    @elseif($sisaHari <= 1)
                        <span class="px-3 py-1 text-xs rounded-full bg-[#7E46CE]/20 text-[#4436BA] font-medium">
                            {{ $sisaHari }} Hari Lagi
                        </span>
                    @else
                        <span class="px-3 py-1 text-xs rounded-full bg-[#7E46CE]/10 text-[#4436BA] font-medium">
                            Aman
                        </span>
                    @endif
                </div>
                @empty
                <p class="text-sm text-gray-500">
                    Tidak ada buku sedang dipinjam.
                </p>
                @endforelse
            </div>
        </div>

        <!-- Buku Favorit -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-semibold text-lg text-[#4436BA] mb-4">
                Buku Favorit Saya
            </h3>

            @if($bukuFavorit->count())
            <div class="flex gap-4 overflow-x-auto pb-2">

                @foreach($bukuFavorit as $buku)
                <a href="{{ route('peminjam.buku.detail', $buku->id) }}"
                   class="min-w-[160px] bg-white border border-[#7E46CE]/20 rounded-xl shadow-sm hover:shadow-md hover:border-[#7E46CE] transition">

                    <img src="{{ $buku->cover
                        ? asset('storage/'.$buku->cover)
                        : asset('images/default-book.png') }}"
                         class="h-40 w-full object-cover rounded-t-xl">

                    <div class="p-3">
                        <p class="text-sm font-semibold line-clamp-2 text-gray-800">
                            {{ $buku->judul_buku }}
                        </p>
                    </div>

                </a>
                @endforeach

            </div>
            @else
            <p class="text-sm text-gray-500">
                Belum ada buku favorit.
            </p>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="{{ route('peminjam.buku.index') }}"
               class="bg-[#4436BA] text-white p-4 rounded-2xl text-center font-medium hover:bg-[#7E46CE] transition shadow-sm">
                Cari Buku
            </a>

            <a href="{{ route('peminjam.riwayat-peminjaman.index') }}"
               class="bg-white border border-[#7E46CE] text-[#4436BA] p-4 rounded-2xl text-center font-medium hover:bg-[#7E46CE]/10 transition shadow-sm">
                Lihat Riwayat
            </a>

            <button onclick="openDendaModal()"
                class="bg-white border border-red-400 text-red-500 p-4 rounded-2xl text-center font-medium hover:bg-red-50 transition shadow-sm w-full">
                Lihat Denda
            </button>

        </div>

        <!-- Progress -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <p class="text-sm text-gray-600">
                📚 {{ $bukuAktif }} dari {{ $maksimalPinjam }} buku sedang dipinjam.
            </p>

            <div class="w-full bg-gray-200 rounded-full h-3 mt-3">
                <div class="bg-[#4436BA] h-3 rounded-full transition-all duration-500"
                    style="width: {{ $persentaseKuota }}%">
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL DENDA -->
    <div id="dendaModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl p-6 border-t-4 border-[#4436BA]">

            <h2 class="text-lg font-bold mb-4 text-[#4436BA]">
                Detail Denda
            </h2>

            @if($dendaBelumBayar->count())
            <div class="space-y-4 max-h-64 overflow-y-auto">
                @foreach($dendaBelumBayar as $item)
                <div class="border border-[#7E46CE]/20 rounded-xl p-3">
                    <p class="font-semibold">
                        {{ $item->buku->judul_buku }}
                    </p>

                    <p class="text-sm text-gray-500">
                        Jatuh Tempo:
                        {{ $item->tanggal_jatuh_tempo->format('d M Y') }}
                    </p>

                    <p class="text-sm text-red-600 font-semibold mt-1">
                        Denda:
                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                    </p>

                    <p class="text-xs text-gray-500">
                        Status: {{ ucwords(str_replace('_', ' ', $item->status_pembayaran)) }}
                    </p>
                </div>
                @endforeach
            </div>

            <div class="mt-4 border-t pt-3 text-right">
                <p class="font-bold text-red-600">
                    Total: Rp {{ number_format($totalDenda, 0, ',', '.') }}
                </p>
            </div>
            @else
            <p class="text-sm text-gray-500">
                Tidak ada denda aktif.
            </p>
            @endif

            <div class="flex justify-end mt-4">
                <button onclick="closeDendaModal()"
                        class="px-4 py-2 bg-[#4436BA] text-white rounded-xl hover:bg-[#7E46CE] transition">
                    Tutup
                </button>
            </div>

        </div>
    </div>

    <script>
        function openDendaModal() {
            document.getElementById('dendaModal').classList.remove('hidden');
            document.getElementById('dendaModal').classList.add('flex');
        }

        function closeDendaModal() {
            document.getElementById('dendaModal').classList.add('hidden');
            document.getElementById('dendaModal').classList.remove('flex');
        }
    </script>

</x-app-layout>
