<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#4436BA]">
            Data Buku
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#F5F3FF] py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="bg-[#EDE9FE] border border-[#7E46CE]/30
                            text-[#4436BA] px-5 py-4 rounded-2xl shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Alert --}}
            @if(session('error'))
                <div class="bg-red-100 border border-red-200
                            text-red-600 px-5 py-4 rounded-2xl shadow-sm">
                    {{ session('error') }}
                </div>
            @endif


            {{-- Card Container --}}
            <div class="bg-white rounded-3xl shadow-sm p-8">

                {{-- Top Section --}}
                <div class="flex flex-col md:flex-row
                            md:items-center md:justify-between gap-4 mb-8">

                    {{-- Search --}}
                    <form method="GET" class="flex gap-2">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari judul / pengarang / kategori..."
                               class="border border-gray-300 rounded-xl px-4 py-2
                                      focus:ring-2 focus:ring-[#7E46CE]
                                      focus:outline-none w-64">

                        <button class="bg-[#4436BA] hover:bg-[#7E46CE]
                                       text-white px-5 py-2 rounded-xl
                                       transition shadow-sm">
                            Cari
                        </button>
                    </form>

                    {{-- Action Buttons --}}
                    <div class="flex gap-3">
                        <a href="{{ route('admin.data-buku.export') }}"
                           class="border border-[#7E46CE]
                                  text-[#4436BA] px-6 py-2 rounded-xl
                                  hover:bg-[#F5F3FF] transition">
                            Export Excel
                        </a>

                        <a href="{{ route('admin.data-buku.create') }}"
                           class="bg-[#4436BA] hover:bg-[#7E46CE]
                                  text-white px-6 py-2 rounded-xl
                                  shadow-sm transition">
                            + Tambah Buku
                        </a>
                    </div>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#7E46CE]">
                            <tr class="text-white">
                                <th class="px-4 py-3 w-16">No</th>
                                <th class="px-4 py-3">Judul</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-center">Dipinjam</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3">Ditambahkan Oleh</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($buku as $index => $item)
                                <tr class="hover:bg-[#F5F3FF] transition">

                                    <td class="px-4 py-4">
                                        {{ $buku->firstItem() + $index }}
                                    </td>

                                    <td class="px-4 py-4 font-medium text-[#4436BA]">
                                        {{ $item->judul_buku }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $item->kategori->nama_kategori }}
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        {{ $item->jumlah_buku }}
                                    </td>

                                    {{-- Sedang Dipinjam --}}
                                    <td class="px-4 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                     bg-[#F3E8FF] text-[#7E46CE]">
                                            {{ $item->sedang_dipinjam }} Aktif
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-4 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            {{ $item->status === 'tersedia'
                                                ? 'bg-green-100 text-green-600'
                                                : 'bg-red-100 text-red-600' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>

                                    {{-- Creator --}}
                                    <td class="px-4 py-4 text-[#4436BA] font-medium">
                                        {{ $item->creator->nama ?? $item->creator->username ?? '-' }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-4 py-4 flex text-center space-x-2">

                                        <a href="{{ route('admin.data-buku.edit', $item->id) }}"
                                           class="border border-[#7E46CE]
                                                  text-[#4436BA] px-4 py-1.5
                                                  rounded-lg text-xs
                                                  hover:bg-[#F5F3FF] transition">
                                            Edit
                                        </a>

                                        @if($item->sedang_dipinjam > 0)
                                            <button disabled
                                                    title="Buku sedang dipinjam"
                                                    class="bg-gray-300 cursor-not-allowed
                                                           text-white px-4 py-1.5
                                                           rounded-lg text-xs">
                                                Hapus
                                            </button>
                                        @else
                                            <form action="{{ route('admin.data-buku.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Hapus buku ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="bg-red-500 hover:bg-red-600
                                                               text-white px-4 py-1.5
                                                               rounded-lg text-xs transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-8 text-gray-400">
                                        Data buku kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $buku->links() }}
                </div>

                {{-- Note --}}
                <div class="mt-4 text-sm text-gray-400">
                    * Buku yang sedang dipinjam tidak dapat dihapus sampai semua peminjaman dikembalikan.
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
