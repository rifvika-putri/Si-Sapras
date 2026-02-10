<div class="w-64 bg-[#1e40af] min-h-screen flex flex-col shadow-2xl z-20 overflow-hidden font-sans">
    {{-- Header Sidebar dengan Efek Gradasi Halus --}}
    <div class="p-8 text-center flex-shrink-0 bg-gradient-to-b from-blue-700/50 to-transparent">
        <div class="inline-flex p-1 bg-white rounded-2xl shadow-2xl mb-4 ring-4 ring-blue-400/20 group hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/logo-skanic.png') }}" 
                 alt="Logo Skanic" 
                 class="w-16 h-16 object-contain">
        </div>

        <div class="mx-auto px-4 py-1.5 bg-[#001f3f] text-blue-200 rounded-full text-[10px] font-black tracking-[0.2em] uppercase border border-blue-400/30 shadow-inner leading-none flex items-center justify-center">
            {{ Auth::user()->role }}
        </div>
    </div>

    {{-- Navigasi Utama --}}
    <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar pt-2">
        
        {{-- Menu Dashboard --}}
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
            class="flex items-center w-full px-4 py-3 rounded-2xl transition-all duration-300 group
            {{ request()->routeIs('dashboard') 
                ? 'bg-white text-blue-700 shadow-[0_10px_25px_-5px_rgba(255,255,255,0.4)]' 
                : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
            <div class="flex items-center justify-center w-6 h-6 mr-3 text-current">
                <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-blue-700' : 'text-blue-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
            </div>
            <span class="font-bold text-sm tracking-wide leading-none mt-[1px]">{{ __('Dashboard') }}</span>
        </x-nav-link>

        <div class="flex items-center px-4 pt-4 pb-2">
            <span class="text-[10px] font-black text-blue-300/50 uppercase tracking-[0.3em] leading-none">Main Menu</span>
            <div class="flex-1 border-t border-white/10 ml-3"></div>
        </div>

        {{-- Admin Only: Data Pengguna --}}
        @if(Auth::user()->role == 'admin')
        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')" 
            class="flex items-center w-full px-4 py-3 rounded-2xl transition-all duration-300 group
            {{ request()->routeIs('users.index') 
                ? 'bg-white text-blue-700 shadow-[0_10px_25px_-5px_rgba(255,255,255,0.4)]' 
                : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
            <div class="flex items-center justify-center w-6 h-6 mr-3 text-current">
                <svg class="w-5 h-5 {{ request()->routeIs('users.index') ? 'text-blue-700' : 'text-blue-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <span class="font-bold text-sm tracking-wide leading-none mt-[1px]">{{ __('Data Pengguna') }}</span>
        </x-nav-link>
        @endif

        {{-- Admin & Petugas: Stok Barang --}}
        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'petugas')
        <x-nav-link :href="route('barang.index')" :active="request()->routeIs('barang.index')" 
            class="flex items-center w-full px-4 py-3 rounded-2xl transition-all duration-300 group
            {{ request()->routeIs('barang.index') 
                ? 'bg-white text-blue-700 shadow-[0_10px_25px_-5px_rgba(255,255,255,0.4)]' 
                : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
            <div class="flex items-center justify-center w-6 h-6 mr-3 text-current">
                <svg class="w-5 h-5 {{ request()->routeIs('barang.index') ? 'text-blue-700' : 'text-blue-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V5M4 7v10l8 4"></path>
                </svg>
            </div>
            <span class="font-bold text-sm tracking-wide leading-none mt-[1px]">{{ __('Stok Barang') }}</span>
        </x-nav-link>

        {{-- Admin & Petugas: Kategori --}}
        <x-nav-link :href="route('category.index')" :active="request()->routeIs('category.index')" 
            class="flex items-center w-full px-4 py-3 rounded-2xl transition-all duration-300 group
            {{ request()->routeIs('category.*') 
                ? 'bg-white text-blue-700 shadow-[0_10px_25px_-5px_rgba(255,255,255,0.4)]' 
                : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
            <div class="flex items-center justify-center w-6 h-6 mr-3 text-current">
                <svg class="w-5 h-5 {{ request()->routeIs('category.*') ? 'text-blue-700' : 'text-blue-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>
            <span class="font-bold text-sm tracking-wide leading-none mt-[1px]">{{ __('Kategori') }}</span>
        </x-nav-link>
        @endif

        <div class="flex items-center px-4 pt-4 pb-2">
            <span class="text-[10px] font-black text-blue-300/50 uppercase tracking-[0.3em] leading-none">Transaksi</span>
            <div class="flex-1 border-t border-white/10 ml-3"></div>
        </div>

        {{-- Data Peminjaman --}}
        <x-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.index')" 
            class="flex items-center w-full px-4 py-3 rounded-2xl transition-all duration-300 group
            {{ request()->routeIs('peminjaman.index') 
                ? 'bg-white text-blue-700 shadow-[0_10px_25px_-5px_rgba(255,255,255,0.4)]' 
                : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
            <div class="flex items-center justify-center w-6 h-6 mr-3 text-current">
                <svg class="w-5 h-5 {{ request()->routeIs('peminjaman.index') ? 'text-blue-700' : 'text-blue-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
            </div>
            <span class="font-bold text-sm tracking-wide leading-none mt-[1px]">{{ __('Data Peminjaman') }}</span>
        </x-nav-link>

        {{-- Data Pengembalian --}}
        <x-nav-link :href="route('pengembalian.index')" :active="request()->routeIs('pengembalian.index')" 
    class="flex items-center w-full px-4 py-3 rounded-2xl transition-all duration-300 group
    {{ request()->routeIs('pengembalian.index') 
        ? 'bg-white text-blue-700 shadow-[0_10px_25px_-5px_rgba(255,255,255,0.4)]' 
        : 'text-blue-100 hover:bg-white/10 hover:translate-x-1' }}">
    
    <div class="flex items-center justify-center w-6 h-6 mr-3">
        <svg class="w-5 h-5 {{ request()->routeIs('pengembalian.index') ? 'text-blue-700' : 'text-blue-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
        </svg>
    </div>
    <span class="font-bold text-sm tracking-wide leading-none mt-[1px]">Data Pengembalian</span>
</x-nav-link>

    {{-- Footer dengan Tombol Logout --}}
    <div class="p-4 bg-blue-900/30 backdrop-blur-md">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="group flex items-center justify-center w-full py-3 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white rounded-2xl font-bold transition-all duration-300 border border-red-500/20 hover:border-red-500 shadow-lg leading-none">
                <svg class="w-5 h-5 mr-2 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span class="mt-[1px]">Keluar Aplikasi</span>
            </button>
        </form>
    </div>
</div>
