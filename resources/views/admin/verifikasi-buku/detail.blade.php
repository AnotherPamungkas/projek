<x-app-layout>
    <div class="p-8 bg-[#F3F0FF] min-h-screen">

        <div class="max-w-5xl mx-auto bg-white rounded-3xl shadow-xl border border-[#D6CCFF] overflow-hidden">

            <!-- HEADER -->
            <div class="bg-gradient-to-r from-[#6C5CE7] to-[#5A4FCF] px-8 py-6 text-white">
                <h1 class="text-2xl font-bold">
                    Detail Buku
                </h1>
                <p class="text-sm opacity-90">
                    Informasi lengkap buku yang akan diverifikasi
                </p>
            </div>

            <div class="p-8 grid md:grid-cols-3 gap-8">

                <!-- COVER -->
                <div>
                    @if($buku->cover)
                        <img src="{{ asset('storage/'.$buku->cover) }}"
                             class="w-full rounded-2xl shadow-md border border-[#D6CCFF]">
                    @else
                        <div class="w-full h-60 bg-[#F3F0FF] rounded-2xl flex items-center justify-center text-gray-400 border border-[#D6CCFF]">
                            Tidak ada cover
                        </div>
                    @endif
                </div>

                <!-- INFORMASI -->
                <div class="md:col-span-2 space-y-4">

                    <div>
                        <h2 class="text-2xl font-bold text-[#6C5CE7]">
                            {{ $buku->judul_buku }}
                        </h2>
                        <p class="text-gray-500 mt-1">
                            Oleh {{ $buku->pengarang }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-sm mt-4">

                        <div>
                            <p class="text-gray-500">Penerbit</p>
                            <p class="font-semibold text-gray-700">
                                {{ $buku->penerbit }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Tahun Terbit</p>
                            <p class="font-semibold text-gray-700">
                                {{ $buku->tahun_terbit }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Jumlah Buku</p>
                            <p class="font-semibold text-gray-700">
                                {{ $buku->jumlah_buku }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Status</p>

                            @php
                                $formattedStatus = str_replace('_', ' ', $buku->status);
                                $formattedStatus = ucwords($formattedStatus);
                            @endphp

                            <span class="inline-block bg-[#D6CCFF] text-[#5A4FCF] px-4 py-1 rounded-full text-xs font-semibold">
                                {{ $formattedStatus }}
                            </span>

                        </div>

                    </div>

                    <div class="mt-6">
                        <p class="text-gray-500 mb-1">Deskripsi</p>
                        <p class="text-gray-700 leading-relaxed">
                            {{ $buku->deskripsi }}
                        </p>
                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="mt-8 flex flex-wrap gap-4">

                        <form action="{{ route('admin.verifikasi-buku.verify', $buku->id) }}" method="POST">
                            @csrf
                            <button class="bg-green-600 text-white px-5 py-2 rounded-xl hover:bg-green-700 transition shadow-sm">
                                Setujui
                            </button>
                        </form>

                        <form action="{{ route('admin.verifikasi-buku.reject', $buku->id) }}" method="POST">
                            @csrf
                            <button class="bg-red-600 text-white px-5 py-2 rounded-xl hover:bg-red-700 transition shadow-sm">
                                Tolak
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
