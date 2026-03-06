<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#594DC0] leading-tight">
                Tambah Petugas
            </h2>
            <p class="text-sm text-gray-500">
                Tambahkan akun petugas baru untuk mengelola sistem perpustakaan.
            </p>
        </div>
    </x-slot>

    <div class="py-10 bg-[#F4F2FF] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">

                {{-- Header Card --}}
                <div class="bg-[#594DC0] px-8 py-5">
                    <h3 class="text-white font-semibold text-lg">
                        Form Tambah Petugas
                    </h3>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.data-petugas.store') }}"
                          method="POST"
                          class="space-y-6">
                        @csrf

                        {{-- Nama --}}
                        <div>
                            <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                Nama Lengkap
                            </label>
                            <input type="text" name="nama"
                                   class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                          focus:ring-2 focus:ring-[#594DC0]
                                          focus:border-[#594DC0]
                                          focus:outline-none transition"
                                   required>
                        </div>

                        {{-- Username --}}
                        <div>
                            <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                Username
                            </label>
                            <input type="text" name="username"
                                   class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                          focus:ring-2 focus:ring-[#594DC0]
                                          focus:border-[#594DC0]
                                          focus:outline-none transition"
                                   required>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                Email
                            </label>
                            <input type="email" name="email"
                                   class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                          focus:ring-2 focus:ring-[#594DC0]
                                          focus:border-[#594DC0]
                                          focus:outline-none transition"
                                   required>
                        </div>

                        {{-- Password --}}
                        <div>
                            <label class="block text-sm font-medium mb-2 text-[#594DC0]">
                                Password
                            </label>
                            <input type="password" name="password"
                                   class="w-full border border-purple-200 rounded-xl px-4 py-2.5
                                          focus:ring-2 focus:ring-[#594DC0]
                                          focus:border-[#594DC0]
                                          focus:outline-none transition"
                                   required>
                        </div>

                        {{-- Actions --}}
                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">

                            <a href="{{ route('admin.data-petugas.index') }}"
                               class="px-5 py-2.5 rounded-xl border border-gray-300
                                      text-gray-600 hover:bg-gray-100 transition">
                                Kembali
                            </a>

                            <button
                                class="bg-[#594DC0] hover:bg-[#4a3db3]
                                       text-white px-6 py-2.5 rounded-xl
                                       shadow transition">
                                Simpan
                            </button>

                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
