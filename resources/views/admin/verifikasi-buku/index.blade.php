<x-app-layout>
    <div class="p-8 bg-[#F3F0FF] min-h-screen">

        <div class="max-w-6xl mx-auto">

            <!-- HEADER -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-[#6C5CE7]">
                    Verifikasi Buku
                </h1>
                <p class="text-gray-600 mt-1">
                    Daftar buku yang menunggu persetujuan admin
                </p>
            </div>

            @if($dataBuku->isEmpty())

                <div class="bg-white border border-[#D6CCFF] rounded-2xl p-8 text-center shadow-sm">
                    <p class="text-gray-500">
                        Tidak ada buku yang menunggu verifikasi.
                    </p>
                </div>

            @else

                <div class="bg-white border border-[#D6CCFF] rounded-3xl shadow-lg overflow-hidden">

                    <div class="px-6 py-4 border-b border-[#D6CCFF] bg-[#F3F0FF]">
                        <h2 class="font-semibold text-[#6C5CE7]">
                            Buku Menunggu Validasi
                        </h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">

                            <thead class="bg-[#F3F0FF] text-[#5A4FCF]">
                                <tr>
                                    <th class="px-6 py-4 text-left">Judul</th>
                                    <th class="px-6 py-4 text-left">Pengarang</th>
                                    <th class="px-6 py-4 text-left">Tahun</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#D6CCFF]">

                                @foreach ($dataBuku as $buku)
                                    <tr class="hover:bg-[#F3F0FF]/50 transition">

                                        <td class="px-6 py-4 font-medium text-gray-800">
                                            {{ $buku->judul_buku }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $buku->pengarang }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $buku->tahun_terbit }}
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ route('admin.verifikasi-buku.detail', $buku->id) }}"
                                               class="inline-block bg-[#6C5CE7] text-white px-4 py-2 rounded-xl hover:bg-[#5A4FCF] transition shadow-sm">
                                                Detail
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>
