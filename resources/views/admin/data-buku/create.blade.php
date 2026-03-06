<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#594DC0] leading-tight">
                Tambah Buku
            </h2>
            <p class="text-sm text-gray-500">
                Tambahkan data buku baru ke dalam sistem perpustakaan.
            </p>
        </div>
    </x-slot>

    <div class="py-10 bg-[#F4F2FF] min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl">
                    <ul class="text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">

                {{-- Header Card --}}
                <div class="bg-[#594DC0] px-8 py-5">
                    <h3 class="text-white font-semibold text-lg">
                        Form Tambah Buku
                    </h3>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.data-buku.store') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- Judul --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Judul Buku
                                </label>
                                <input type="text" name="judul_buku"
                                       class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                              focus:ring-2 focus:ring-[#594DC0]
                                              focus:border-[#594DC0] transition"
                                       required>
                            </div>

                            {{-- Pengarang --}}
                            <div>
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Pengarang
                                </label>
                                <input type="text" name="pengarang"
                                       class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                              focus:ring-2 focus:ring-[#594DC0]
                                              focus:border-[#594DC0] transition"
                                       required>
                            </div>

                            {{-- Penerbit --}}
                            <div>
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Penerbit
                                </label>
                                <input type="text" name="penerbit"
                                       class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                              focus:ring-2 focus:ring-[#594DC0]
                                              focus:border-[#594DC0] transition"
                                       required>
                            </div>

                            {{-- Tahun --}}
                            <div>
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Tahun Terbit
                                </label>
                                <input type="text" name="tahun_terbit"
                                       placeholder="Contoh: 2024"
                                       class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                              focus:ring-2 focus:ring-[#594DC0]
                                              focus:border-[#594DC0] transition"
                                       required>
                            </div>

                            {{-- Kategori --}}
                            <div>
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Kategori
                                </label>
                                <select name="kategori_id"
                                        class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                               focus:ring-2 focus:ring-[#594DC0]
                                               focus:border-[#594DC0] transition"
                                        required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($kategori as $item)
                                        <option value="{{ $item->id }}">
                                            {{ $item->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Jumlah --}}
                            <div>
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Jumlah Buku
                                </label>
                                <input type="number" name="jumlah_buku" min="1"
                                       class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                              focus:ring-2 focus:ring-[#594DC0]
                                              focus:border-[#594DC0] transition"
                                       required>
                            </div>

                            {{-- Cover --}}
                            <div>
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Cover Buku
                                </label>
                                <input type="file" name="cover" accept="image/*"
                                       class="w-full border border-purple-200 rounded-xl px-4 py-2.5">
                                <p class="text-xs text-gray-500 mt-1">
                                    JPG / PNG (max 2MB)
                                </p>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Deskripsi
                                </label>
                                <textarea name="deskripsi" rows="4"
                                          class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                                 focus:ring-2 focus:ring-[#594DC0]
                                                 focus:border-[#594DC0] transition"></textarea>
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="flex justify-end gap-3 pt-6 border-t border-gray-100">
                            <a href="{{ route('admin.data-buku.index') }}"
                               class="px-5 py-2.5 rounded-xl border border-gray-300
                                      text-gray-600 hover:bg-gray-100 transition">
                                Kembali
                            </a>

                            <button
                                class="bg-[#594DC0] hover:bg-[#4a3db3]
                                       text-white px-6 py-2.5 rounded-xl shadow transition">
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
