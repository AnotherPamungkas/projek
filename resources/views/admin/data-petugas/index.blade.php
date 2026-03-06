<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#4436BA]">
            Manajemen Data Petugas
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

            {{-- Card Container --}}
            <div class="bg-white rounded-3xl shadow-sm p-8">

                {{-- Top Actions --}}
                <div class="flex flex-col md:flex-row md:items-center
                            md:justify-between gap-4 mb-8">

                    {{-- Search --}}
                    <form method="GET" class="flex gap-2">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nama / username / email..."
                               class="border border-gray-300 rounded-xl px-4 py-2
                                      focus:ring-2 focus:ring-[#7E46CE] focus:outline-none">

                        <button class="bg-[#4436BA] hover:bg-[#7E46CE]
                                       text-white px-5 py-2 rounded-xl
                                       transition shadow-sm">
                            Cari
                        </button>
                    </form>

                    {{-- Action Buttons --}}
                    <div class="flex gap-3">

                        <a href="{{ route('admin.data-petugas.create') }}"
                           class="bg-[#4436BA] hover:bg-[#7E46CE]
                                  text-white px-6 py-2 rounded-xl
                                  shadow-sm transition">
                            + Tambah Petugas
                        </a>

                        <a href="{{ route('admin.data-petugas.export') }}"
                           class="border border-[#7E46CE]
                                  text-[#4436BA] px-6 py-2 rounded-xl
                                  hover:bg-[#F5F3FF] transition">
                            Export Excel
                        </a>

                    </div>

                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">

                        <thead>
                            <tr class="text-gray-500 border-b border-gray-200">
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Username</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($petugas as $index => $item)
                                <tr class="hover:bg-[#F5F3FF] transition">

                                    <td class="px-4 py-4">
                                        {{ $petugas->firstItem() + $index }}
                                    </td>

                                    <td class="px-4 py-4 font-medium text-[#4436BA]">
                                        {{ $item->nama }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $item->username }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $item->email }}
                                    </td>

                                    <td class="px-4 py-4 text-center space-x-2">

                                        <a href="{{ route('admin.data-petugas.edit', $item->id) }}"
                                           class="border border-[#7E46CE]
                                                  text-[#4436BA] px-4 py-1.5
                                                  rounded-lg text-xs
                                                  hover:bg-[#F5F3FF] transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.data-petugas.destroy', $item->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin hapus petugas ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="bg-red-500 hover:bg-red-600
                                                           text-white px-4 py-1.5
                                                           rounded-lg text-xs transition">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-gray-400">
                                        Data petugas kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $petugas->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
