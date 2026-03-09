<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPETO - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar (mobile hidden by default) -->
        <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden md:hidden z-20 transition-opacity"></div>
        <div id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-blue-800 text-white transform -translate-x-full transition-transform duration-300 ease-in-out md:relative md:translate-x-0 md:w-64 z-30">
            <div class="p-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-11 h-11 rounded">
                    <div>
                        <h1 class="text-xl font-bold">SIPETO</h1>
                        <p class="text-sm">Sistem Penjualan Toko</p>
                    </div>
                </div>
            </div>
            <nav class="mt-8">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-blue-700 {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">Dashboard</a>

                @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'kasir']))
                <!-- Data Barang Dropdown -->
                <div class="relative">
                    <button onclick="toggleBarangMenu()" class="w-full text-left px-4 py-2 hover:bg-blue-700 flex justify-between items-center {{ request()->routeIs('barang.*') ? 'bg-blue-700' : '' }}">
                        Data Barang
                        <span class="text-xs" id="barang-arrow">▼</span>
                    </button>
                    <div id="barang-menu" class="bg-blue-900 pl-4 {{ request()->routeIs('barang.*') ? '' : 'hidden' }}">
                        <a href="{{ route('barang.index') }}" class="block px-4 py-2 hover:bg-blue-700 text-sm border-l-2 border-blue-700 {{ request()->routeIs('barang.index', 'barang.create', 'barang.edit') ? 'bg-blue-700' : '' }}">Kelola Barang</a>
                        <a href="{{ route('barang.stok.hampir-habis') }}" class="block px-4 py-2 hover:bg-blue-700 text-sm border-l-2 border-blue-700 {{ request()->routeIs('barang.stok.hampir-habis*') ? 'bg-blue-700' : '' }}">Barang Hampir Habis</a>
                        <a href="{{ route('barang.stok.habis') }}" class="block px-4 py-2 hover:bg-blue-700 text-sm border-l-2 border-blue-700 {{ request()->routeIs('barang.stok.habis*') ? 'bg-blue-700' : '' }}">Barang Habis</a>
                    </div>
                </div>
                <a href="{{ route('transaksi.index') }}" class="block px-4 py-2 hover:bg-blue-700 {{ request()->routeIs('transaksi.*') ? 'bg-blue-700' : '' }}">Transaksi Penjualan</a>

                <!-- Data Pelanggan -->
                <a href="{{ route('pelanggan.index') }}" class="block px-4 py-2 hover:bg-blue-700 {{ request()->routeIs('pelanggan.*') ? 'bg-blue-700' : '' }}">Data Pelanggan</a>

                <!-- Pembayaran Tagihan Dropdown -->
                <div class="relative">
                    <button onclick="togglePaymentMenu()" class="w-full text-left px-4 py-2 hover:bg-blue-700 flex justify-between items-center {{ request()->routeIs('pembayaran.pln.*', 'pembayaran.pdam.*', 'pembayaran.token.*') ? 'bg-blue-700' : '' }}">
                        Pembayaran Tagihan
                        <span class="text-xs" id="payment-arrow">▼</span>
                    </button>
                    <div id="payment-menu" class="bg-blue-900 pl-4 {{ request()->routeIs('pembayaran.pln.*', 'pembayaran.pdam.*', 'pembayaran.token.*') ? '' : 'hidden' }}">
                        <a href="{{ route('pembayaran.pln.index') }}" class="block px-4 py-2 hover:bg-blue-700 text-sm border-l-2 border-blue-700 {{ request()->routeIs('pembayaran.pln.*') ? 'bg-blue-700' : '' }}">PLN Pascabayar</a>
                        <a href="{{ route('pembayaran.pdam.index') }}" class="block px-4 py-2 hover:bg-blue-700 text-sm border-l-2 border-blue-700 {{ request()->routeIs('pembayaran.pdam.*') ? 'bg-blue-700' : '' }}">PDAM</a>
                        <a href="{{ route('pembayaran.token.index') }}" class="block px-4 py-2 hover:bg-blue-700 text-sm border-l-2 border-blue-700 {{ request()->routeIs('pembayaran.token.*') ? 'bg-blue-700' : '' }}">Token Listrik</a>
                    </div>
                </div>
                @endif

                @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'pemilik']))
                <a href="{{ route('laporan.penjualan') }}" class="block px-4 py-2 hover:bg-blue-700 {{ request()->routeIs('laporan.penjualan') ? 'bg-blue-700' : '' }}">Laporan Penjualan</a>
                <a href="{{ route('laporan.keuntungan') }}" class="block px-4 py-2 hover:bg-blue-700 {{ request()->routeIs('laporan.keuntungan') ? 'bg-blue-700' : '' }}">Laporan Keuntungan</a>
                @endif
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 w-full overflow-hidden flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow px-4 md:px-6 py-4 flex justify-between items-center gap-2 md:gap-4">
                <!-- hamburger for mobile -->
                <button id="sidebarToggle" class="md:hidden text-gray-600 hover:text-gray-900 focus:outline-none shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <h2 class="text-lg md:text-2xl font-semibold flex-1">@yield('title', 'Dashboard')</h2>
                <div class="flex items-center space-x-2 md:space-x-4 shrink-0">
                    <span class="hidden sm:inline text-xs md:text-base">{{ auth()->check() ? auth()->user()->nama : 'Guest' }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-2 md:px-4 py-2 rounded text-xs md:text-base hover:bg-red-600">Logout</button>
                    </form>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-4 md:p-6 bg-gray-100">
                @if(session('success'))
                    <div id="flash-success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                    <script>
                        // show popup alert on success
                        document.addEventListener('DOMContentLoaded', function() {
                            alert("{{ session('success') }}");
                        });
                    </script>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toggle = document.getElementById('sidebarToggle');
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('overlay');
            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }
            toggle && toggle.addEventListener('click', toggleSidebar);
            overlay && overlay.addEventListener('click', toggleSidebar);
        });

        function togglePaymentMenu() {
            const menu = document.getElementById('payment-menu');
            const arrow = document.getElementById('payment-arrow');
            menu.classList.toggle('hidden');
            arrow.textContent = menu.classList.contains('hidden') ? '▼' : '▲';
        }

        function toggleBarangMenu() {
            const menu = document.getElementById('barang-menu');
            const arrow = document.getElementById('barang-arrow');
            menu.classList.toggle('hidden');
            arrow.textContent = menu.classList.contains('hidden') ? '▼' : '▲';
        }
    </script>
</body>
</html>
