<!-- ===== NAVBAR ===== -->
    <nav class="bg-blue-600 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <img src="{{ asset('images/bus-eksekutif.jpg') }}" alt="Logo" class="w-10 h-10 rounded-full object-cover">
                    <a href="/" class="text-lg font-semibold">
                        AKAP Bogor–Bandung
                    </a>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex space-x-6">
                    <a href="/" class="hover:text-orange-300 {{ request()->is('/') ? 'font-bold text-orange-300' : '' }}">Kelas Bus</a>
                    <a href="{{ route('pemesanan.create') }}" class="hover:text-orange-300 {{ request()->is('pemesanan') ? 'font-bold text-orange-300' : '' }}">Pesan Tiket</a>
                    <a href="{{ route('hasil.tabbok') }}" class="hover:text-orange-300 {{ request()->is('riwayat') ? 'font-bold text-orange-300' : '' }}">Riwayat Pemesanan</a>
                </div>

                <!-- Tombol Menu Mobile -->
                <div class="md:hidden flex items-center">
                    <button id="menu-toggle" class="focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="hidden md:hidden bg-blue-700">
            <a href="/" class="block px-4 py-2 hover:bg-blue-500">Kelas Bus</a>
            <a href="{{ route('pemesanan.create') }}" class="block px-4 py-2 hover:bg-blue-500">Pesan Tiket</a>
            <a href="{{ route('hasil.tabbok') }}" class="block px-4 py-2 hover:bg-blue-500">Riwayat Pemesanan</a>
        </div>
    </nav>

    <!-- Script Navbar Toggle -->
    <script>
        document.getElementById('menu-toggle').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>