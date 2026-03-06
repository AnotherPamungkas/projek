<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#594DC0] leading-tight">
                Edit Buku
            </h2>
            <p class="text-sm text-gray-500">
                Perbarui informasi dan detail buku.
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
                        Form Edit Buku
                    </h3>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.data-buku.update', $buku->id) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- Judul Buku --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Judul Buku
                                </label>
                                <input type="text" name="judul_buku"
                                       value="{{ $buku->judul_buku }}"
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
                                       value="{{ $buku->pengarang }}"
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
                                       value="{{ $buku->penerbit }}"
                                       class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                              focus:ring-2 focus:ring-[#594DC0]
                                              focus:border-[#594DC0] transition"
                                       required>
                            </div>

                            {{-- Tahun Terbit --}}
                            <div>
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Tahun Terbit
                                </label>
                                <input type="text" name="tahun_terbit"
                                       value="{{ $buku->tahun_terbit }}"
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
                                    @foreach($kategori as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $buku->kategori_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Jumlah Buku --}}
                            <div>
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Jumlah Buku
                                </label>
                                <input type="number" name="jumlah_buku"
                                       value="{{ $buku->jumlah_buku }}"
                                       min="1"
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

                                @if($buku->cover)
                                    <img src="{{ asset('storage/cover-buku/' . $buku->cover) }}"
                                         class="w-32 mb-3 rounded-xl shadow">
                                @endif

                                <input type="file" name="cover"
                                       accept="image/*"
                                       class="w-full border border-purple-200 rounded-xl px-4 py-2.5">

                                <p class="text-xs text-gray-500 mt-1">
                                    Kosongkan jika tidak ingin mengganti cover
                                </p>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                    Deskripsi
                                </label>
                                <textarea name="deskripsi"
                                          rows="4"
                                          class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                                 focus:ring-2 focus:ring-[#594DC0]
                                                 focus:border-[#594DC0] transition">{{ $buku->deskripsi }}</textarea>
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
                                Update
                            </button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
