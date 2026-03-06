<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#4436BA]">
            Data Kategori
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

                {{-- Top Section --}}
                <div class="flex flex-col md:flex-row
                            md:items-center md:justify-between gap-4 mb-8">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-700">
                            Daftar Kategori Buku
                        </h3>
                    </div>

                    <a href="{{ route('admin.data-kategori.create') }}"
                       class="bg-[#4436BA] hover:bg-[#7E46CE]
                              text-white px-6 py-2 rounded-xl
                              shadow-sm transition">
                        + Tambah Kategori
                    </a>

                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#7E46CE] ">
                            <tr class="text-white border-b border-gray-200">
                                <th class="px-4 py-3 w-16">No</th>
                                <th class="px-4 py-3">Nama Kategori</th>
                                <th class="px-4 py-3 text-center">Jumlah Buku</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($kategori as $item)
                                <tr class="hover:bg-[#F5F3FF] transition">

                                    <td class="px-4 py-4">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-4 py-4 font-medium text-[#4436BA]">
                                        {{ $item->nama_kategori }}
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                     bg-[#F3E8FF] text-[#7E46CE]">
                                            {{ $item->buku_count }} Buku
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 text-center space-x-2">

                                        <a href="{{ route('admin.data-kategori.edit', $item->id) }}"
                                           class="border border-[#7E46CE]
                                                  text-[#4436BA] px-4 py-1.5
                                                  rounded-lg text-xs
                                                  hover:bg-[#F5F3FF] transition">
                                            Edit
                                        </a>

                                        @if($item->buku_count > 0)
                                            <button disabled
                                                    title="Kategori sedang digunakan"
                                                    class="bg-gray-300 cursor-not-allowed
                                                           text-white px-4 py-1.5
                                                           rounded-lg text-xs">
                                                Hapus
                                            </button>
                                        @else
                                            <form action="{{ route('admin.data-kategori.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Yakin hapus kategori ini?')">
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
                                    <td colspan="4" class="text-center py-8 text-gray-400">
                                        Data kategori masih kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
