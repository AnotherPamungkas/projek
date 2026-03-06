<nav x-data="{ open: false }" class="bg-white shadow-md border-b border-[#7E46CE]/20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- LEFT SECTION -->
            <div class="flex items-center space-x-10">

                <!-- Brand -->
                <a href="{{ route('peminjam.dashboard') }}"
                   class="text-xl font-bold text-[#4436BA] tracking-wide">
                    BookBoo
                </a>

                <!-- Menu -->
                <div class="hidden sm:flex space-x-8 text-sm font-medium">

                    <a href="{{ route('peminjam.dashboard') }}"
                        class="relative transition duration-200
                        {{ request()->routeIs('peminjam.dashboard')
                            ? 'text-[#4436BA] after:absolute after:-bottom-2 after:left-0 after:w-full after:h-[2px] after:bg-[#4436BA]'
                            : 'text-gray-600 hover:text-[#7E46CE]' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('peminjam.buku.index') }}"
                        class="relative transition duration-200
                        {{ request()->routeIs('peminjam.buku.*')
                            ? 'text-[#4436BA] after:absolute after:-bottom-2 after:left-0 after:w-full after:h-[2px] after:bg-[#4436BA]'
                            : 'text-gray-600 hover:text-[#7E46CE]' }}">
                        Katalog Buku
                    </a>

                    <a href="{{ route('peminjam.riwayat-peminjaman.index') }}"
                        class="relative transition duration-200
                        {{ request()->routeIs('peminjam.riwayat-peminjaman.*')
                            ? 'text-[#4436BA] after:absolute after:-bottom-2 after:left-0 after:w-full after:h-[2px] after:bg-[#4436BA]'
                            : 'text-gray-600 hover:text-[#7E46CE]' }}">
                        Riwayat
                    </a>

                    <a href="{{ route('profil-peminjam.index') }}"
                        class="relative transition duration-200
                        {{ request()->routeIs('profil-peminjam.*')
                            ? 'text-[#4436BA] after:absolute after:-bottom-2 after:left-0 after:w-full after:h-[2px] after:bg-[#4436BA]'
                            : 'text-gray-600 hover:text-[#7E46CE]' }}">
                        Profil
                    </a>

                </div>
            </div>

            <!-- USER DROPDOWN -->
            <div class="relative" x-data="{ userOpen: false }">

                <button @click="userOpen = !userOpen"
                    class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-[#7E46CE] transition">

                    <span>{{ Auth::user()->nama }}</span>

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 transition-transform duration-200"
                        :class="{ 'rotate-180': userOpen }"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Dropdown -->
                <div x-show="userOpen"
                    x-transition
                    @click.away="userOpen = false"
                    class="absolute right-0 mt-3 w-48 bg-white rounded-2xl shadow-lg border border-[#7E46CE]/20 overflow-hidden z-50">

                    <a href="{{ route('profil-peminjam.index') }}"
                        class="block px-4 py-3 text-sm text-gray-700 hover:bg-[#F3EEFF] transition">
                        Profil Saya
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </div>
    </div>
</nav>
