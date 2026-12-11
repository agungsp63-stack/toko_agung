{{-- Navbar Toko Agung --}}
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">

        {{-- Kiri: logo + menu --}}
        <div class="flex items-center gap-6">
            <a href="{{ route('products.index') }}" class="text-xl font-bold text-blue-600">
                Toko Agung
            </a>
            <a href="{{ route('products.index') }}"
                class="hidden sm:inline text-sm font-medium {{ request()->routeIs('products.*') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                Daftar Barang
            </a>
            <a href="{{ route('transactions.index') }}"class="hidden sm:inline text-sm font-medium {{ request()->routeIs('products.*') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                Riwayat Transaksi</a>
        </div>

        {{-- Kanan: nama user + tombol logout --}}
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span class="hidden sm:inline text-sm text-gray-700">{{ Auth::user()->name }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST"
                onsubmit="return confirm('Yakin ingin logout?')">
                @csrf
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white text-sm px-4 py-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
