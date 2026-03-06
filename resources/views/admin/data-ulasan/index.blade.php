<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-[#4436BA]">
                Manajemen Data Ulasan
            </h2>

            <a href="{{ route('admin.data-ulasan.export') }}"
               class="inline-flex items-center gap-2
                      bg-[#4436BA] hover:bg-[#7E46CE]
                      text-white px-6 py-2 rounded-xl
                      shadow-sm transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 4v12m0 0l-3-3m3 3l3-3M4 20h16" />
                </svg>

                Export Excel
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F5F3FF] py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

            <div x-data="{ openImage: false, imageUrl: '' }">

                {{-- Card --}}
                <div class="bg-white rounded-3xl shadow-sm overflow-hidden">

                    {{-- Card Header --}}
                    <div class="px-8 py-6 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-600">
                            Daftar Seluruh Ulasan Pengguna
                        </h3>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-gray-700">

                            <thead class="bg-[#7E46CE]">
                                <tr class="text-white">
                                    <th class="px-6 py-3 text-left">Buku</th>
                                    <th class="px-6 py-3 text-left">Peminjam</th>
                                    <th class="px-6 py-3 text-left">Rating</th>
                                    <th class="px-6 py-3 text-left">Ulasan</th>
                                    <th class="px-6 py-3 text-left">Tanggal</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @forelse($ulasan as $item)
                                    <tr class="hover:bg-[#F5F3FF] transition">

                                        {{-- Buku --}}
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">

                                                <img src="{{ asset('storage/'.$item->buku->cover) }}"
                                                     class="w-16 h-20 object-cover rounded-lg
                                                            cursor-pointer hover:scale-105
                                                            transition shadow-sm"
                                                     @click="imageUrl='{{ asset('storage/'.$item->buku->cover) }}'; openImage=true">

                                                <div>
                                                    <p class="font-medium text-[#4436BA] text-sm">
                                                        {{ $item->buku->judul_buku }}
                                                    </p>
                                                </div>

                                            </div>
                                        </td>

                                        {{-- Peminjam --}}
                                        <td class="px-6 py-5">
                                            <p class="font-medium text-gray-800 text-sm">
                                                {{ $item->peminjam->nama }}
                                            </p>
                                            <p class="text-xs text-gray-400">
                                                {{ $item->peminjam->username }}
                                            </p>
                                        </td>

                                        {{-- Rating --}}
                                        <td class="px-6 py-5">
                                            <span class="inline-flex items-center gap-1
                                                         bg-[#F3E8FF] text-[#7E46CE]
                                                         px-3 py-1 rounded-full
                                                         text-xs font-semibold">
                                                ⭐ {{ $item->rating }}
                                            </span>
                                        </td>

                                        {{-- Ulasan --}}
                                        <td class="px-6 py-5 max-w-xs truncate text-sm text-gray-600">
                                            {{ $item->isi_ulasan }}
                                        </td>

                                        {{-- Tanggal --}}
                                        <td class="px-6 py-5 text-sm text-gray-500">
                                            {{ $item->created_at->format('d M Y') }}
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5"
                                            class="text-center py-12 text-gray-400">
                                            Belum ada ulasan yang tersedia.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>
                    </div>
                </div>

                {{-- Image Modal --}}
                <div x-show="openImage"
                     x-transition.opacity
                     class="fixed inset-0 bg-black bg-opacity-60
                            flex items-center justify-center z-50">

                    <div class="relative bg-white rounded-3xl p-6
                                shadow-2xl max-w-md w-full"
                         @click.away="openImage=false">

                        <button @click="openImage=false"
                                class="absolute top-4 right-4
                                       text-gray-400 hover:text-gray-600">
                            ✕
                        </button>

                        <img :src="imageUrl"
                             class="w-full h-auto rounded-xl shadow-lg">
                    </div>
                </div>

            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $ulasan->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
