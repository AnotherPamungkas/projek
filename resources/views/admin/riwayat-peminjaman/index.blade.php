<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-[#4436BA]">
                Data Riwayat Peminjaman
            </h2>

            <a href="{{ route('admin.riwayat-peminjaman.export', ['search' => $search]) }}"
               class="bg-[#4436BA] hover:bg-[#7E46CE]
                      text-white px-6 py-2 rounded-xl
                      shadow-sm transition">
                Export Excel
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F5F3FF] py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

            {{-- Search --}}
            <div>
                <form method="GET" action="{{ route('admin.riwayat-peminjaman') }}">
                    <div class="flex gap-3">
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari judul buku / nama peminjam..."
                               class="w-full rounded-xl border border-gray-300
                                      px-4 py-2 text-sm
                                      focus:ring-2 focus:ring-[#7E46CE]
                                      focus:outline-none">

                        <button class="bg-[#4436BA] hover:bg-[#7E46CE]
                                       text-white px-6 py-2 rounded-xl
                                       shadow-sm transition">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            {{-- Table Card --}}
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">

                <table class="min-w-full text-sm text-gray-700">

                    <thead class="bg-[#7E46CE]">
                        <tr class="text-white">
                            <th class="px-6 py-3 text-left">Buku</th>
                            <th class="px-6 py-3 text-left">Peminjam</th>
                            <th class="px-6 py-3 text-left">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left">Tanggal Kembali</th>
                            <th class="px-6 py-3 text-left">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($riwayat as $item)
                            <tr class="hover:bg-[#F5F3FF] transition">

                                {{-- Buku --}}
                                <td class="px-6 py-5 font-medium text-[#4436BA]">
                                    {{ $item->buku->judul_buku }}
                                </td>

                                {{-- Peminjam --}}
                                <td class="px-6 py-5">
                                    <div class="font-medium text-gray-800">
                                        {{ $item->peminjam->nama }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ $item->peminjam->username }}
                                    </div>
                                </td>

                                {{-- Tanggal Pinjam --}}
                                <td class="px-6 py-5 text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                                </td>

                                {{-- Tanggal Kembali --}}
                                <td class="px-6 py-5 text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-5">
                                    <span class="bg-green-100 text-green-700
                                                 px-3 py-1 rounded-full
                                                 text-xs font-semibold">
                                        Dikembalikan
                                    </span>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center py-12 text-gray-400">
                                    Data riwayat belum tersedia.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $riwayat->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
