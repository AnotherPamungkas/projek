<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $buku->judul_buku }}</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-white">

    <!-- HEADER -->
    <div class="bg-[#594DC0] text-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4 font-bold">
            Detail Buku
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-10">

        <!-- BACK -->
        <div class="mb-6">
            <a href="{{ route('peminjam.buku.index') }}"
               class="text-[#4436BA] hover:text-[#7E46CE] font-medium transition">
                ← Kembali
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-lg p-10">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                <!-- COVER -->
                <div>
                    <img src="{{ $buku->cover ? asset('storage/'.$buku->cover) : asset('images/default-book.png') }}"
                        class="w-full h-[450px] object-cover rounded-xl shadow">
                </div>

                <!-- INFO -->
                <div>

                    <span class="px-3 py-1 text-xs rounded-full
                                 bg-[#7E46CE]/10 text-[#4436BA] font-semibold">
                        {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                    </span>

                    <h1 class="text-3xl font-bold text-[#4436BA] mt-4">
                        {{ $buku->judul_buku }}
                    </h1>

                    <p class="text-gray-600 mt-2">
                        Oleh <span class="font-semibold">{{ $buku->pengarang }}</span>
                    </p>

                    <div class="mt-4 text-sm text-gray-600 space-y-1">
                        <p>Penerbit: {{ $buku->penerbit }}</p>
                        <p>Tahun: {{ $buku->tahun_terbit }}</p>
                        <p>Stok: {{ $stokTersedia }}</p>
                        <p>Total Favorit: {{ $totalFavorit }}</p>
                    </div>

                    <div class="mt-4">
                        @if($buku->status == 'tersedia')
                        <span class="px-4 py-1 rounded-full
                                     bg-[#7E46CE]/10 text-[#4436BA] text-sm font-medium">
                            Tersedia
                        </span>
                        @else
                        <span class="px-4 py-1 rounded-full
                                     bg-red-100 text-red-600 text-sm font-medium">
                            Sedang Dipinjam
                        </span>
                        @endif
                    </div>

                    <div class="mt-6 space-y-4">

                        <!-- WARNING PROFIL BELUM LENGKAP -->
                        @if(!$profilLengkap)
                        <div class="bg-red-50 border border-red-200 rounded-2xl p-4">
                            <div class="flex items-start gap-3">
                                <div class="text-red-500 text-xl">⚠️</div>
                                <div>
                                    <h4 class="font-semibold text-red-600">
                                        Profil Belum Lengkap
                                    </h4>
                                    <p class="text-sm text-red-500 mt-1">
                                        Kamu harus melengkapi profil terlebih dahulu sebelum bisa mengajukan peminjaman buku.
                                    </p>
                                    <a href="{{ route('profil-peminjam.index') }}"
                                       class="inline-block mt-3 text-sm font-semibold text-[#4436BA] hover:text-[#7E46CE] transition">
                                        Lengkapi Profil Sekarang →
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- FAVORIT -->
                        <form action="{{ route('peminjam.buku.favorit', $buku->id) }}" method="POST">
                            @csrf
                            <button class="w-full py-3 rounded-xl font-semibold transition
                            {{ $isFavorit
                                ? 'bg-red-100 text-red-600 hover:bg-red-200'
                                : 'bg-[#4436BA] text-white hover:bg-[#7E46CE]' }}">
                                {{ $isFavorit ? '❤️ Hapus dari Favorit' : '🤍 Tambahkan ke Favorit' }}
                            </button>
                        </form>

                        <!-- AJUKAN -->
                        @if(!$profilLengkap)
                        <button disabled
                            class="w-full py-3 rounded-xl font-semibold bg-gray-200 text-gray-400 cursor-not-allowed">
                            Ajukan Peminjaman
                        </button>

                        @elseif(!$isDipinjam && $buku->status == 'tersedia')
                        <a href="{{ route('peminjam.form-peminjaman', $buku->id) }}"
                           class="block text-center bg-[#4436BA] text-white py-3 rounded-xl
                                  font-semibold hover:bg-[#7E46CE] transition">
                            Ajukan Peminjaman
                        </a>

                        @elseif($isDipinjam)
                        <div class="text-center py-3 rounded-xl bg-[#7E46CE]/10 text-[#4436BA] font-medium">
                            Buku sedang kamu pinjam
                        </div>

                        @else
                        <div class="text-center py-3 rounded-xl bg-gray-200 text-gray-600 font-medium">
                            Buku tidak tersedia
                        </div>
                        @endif

                    </div>

                </div>
            </div>

            <!-- DESKRIPSI -->
            <div class="mt-10 border-t pt-8">
                <h3 class="text-lg font-semibold text-[#4436BA] mb-3">
                    Deskripsi Buku
                </h3>

                <p class="text-gray-700 leading-relaxed">
                    {{ $buku->deskripsi ?? 'Tidak ada deskripsi tersedia.' }}
                </p>
            </div>

        </div>

    </div>

</body>
</html>
