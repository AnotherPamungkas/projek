<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#4436BA]">
            Manajemen Data Peminjam
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#F5F3FF] py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="bg-[#EDE9FE] border border-[#7E46CE]/30 text-[#4436BA] px-5 py-4 rounded-2xl shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Card Container --}}
            <div class="bg-white rounded-3xl shadow-sm p-8">

                {{-- Top Action --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

                    {{-- Search --}}
                    <form method="GET" class="flex gap-2">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nama peminjam..."
                               class="border border-gray-300 rounded-xl px-4 py-2
                                      focus:ring-2 focus:ring-[#7E46CE] focus:outline-none">

                        <button class="bg-[#4436BA] hover:bg-[#7E46CE]
                                       text-white px-5 py-2 rounded-xl transition shadow-sm">
                            Cari
                        </button>
                    </form>

                    {{-- Export --}}
                    <a href="{{ route('admin.data-peminjam.export') }}"
                       class="bg-[#4436BA] hover:bg-[#7E46CE]
                              text-white px-6 py-2 rounded-xl shadow-sm transition">
                        Export Excel
                    </a>

                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">

                        <thead>
                            <tr class="text-gray-500 border-b border-gray-200">
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Telepon</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($dataPeminjam as $index => $peminjam)
                                <tr class="hover:bg-[#F5F3FF] transition">
                                    <td class="px-4 py-4">
                                        {{ $dataPeminjam->firstItem() + $index }}
                                    </td>

                                    <td class="px-4 py-4 font-medium text-[#4436BA]">
                                        {{ $peminjam->nama }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $peminjam->email }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $peminjam->profil->nomor_telepon ?? '-' }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <form method="POST"
                                              action="{{ route('admin.data-peminjam.destroy', $peminjam->id) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="bg-red-500 hover:bg-red-600
                                                           text-white px-4 py-1.5 rounded-lg transition text-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-gray-400">
                                        Tidak ada data peminjam.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $dataPeminjam->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
