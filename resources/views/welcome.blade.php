<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sisapras - Sistem Informasi Sarana Prasarana</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <nav class="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
        <div class="flex items-center gap-3">
            <div class="bg-blue-600 p-2.5 rounded-xl shadow-lg shadow-blue-200 text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight text-slate-800 uppercase">SISAPRAS</span>
        </div>

        <div class="hidden md:flex gap-8 font-semibold text-slate-500 text-sm">
            <a href="/" class="hover:text-blue-600 transition">Beranda</a>
            <a href="#prosedur" class="hover:text-blue-600 transition">Prosedur</a>
            <a href="#katalog" class="hover:text-blue-600 transition">Katalog</a>
            @auth
                <a href="/riwayat" class="hover:text-blue-600 transition">Riwayat Pinjam</a>
            @endauth
        </div>

        <div class="flex items-center gap-4">
            @auth
                <div class="flex items-center gap-3 bg-white border border-slate-200 py-1.5 pl-4 pr-1.5 rounded-full shadow-sm">
                    <div class="flex flex-col items-end">
                        <span class="text-[10px] font-black text-blue-600 uppercase leading-none">Peminjam</span>
                        <span class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</span>
                    </div>
                    <a href="/profile" class="w-9 h-9 bg-slate-900 rounded-full flex items-center justify-center text-white text-xs font-bold hover:bg-blue-600 transition">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                        @csrf
                        <button type="submit" class="p-2 text-slate-400 hover:text-red-500 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-slate-600 font-bold px-4 text-sm hover:text-blue-600 transition">Masuk</a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-7 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 transition">Daftar</a>
            @endauth
        </div>
    </nav>

    <header class="max-w-7xl mx-auto px-8 py-16 md:py-24 grid md:grid-cols-2 items-center gap-12">
        <div>
            <span class="inline-block px-4 py-1.5 bg-blue-50 text-blue-600 text-[10px] font-black rounded-full mb-6 tracking-widest uppercase italic border border-blue-100">
                @auth Selamat Datang Kembali, {{ Auth::user()->name }} @else Sarana & Prasarana Digital @endauth
            </span>
            <h1 class="text-5xl md:text-6xl font-black text-slate-900 leading-[1.15] mb-6">
                @auth Siap Untuk <br> <span class="text-blue-600 italic">Praktik Hari Ini?</span>
                @else Pinjam Alat Sekolah <br> <span class="text-blue-600 italic">Tanpa Ribet.</span> @endauth
            </h1>
            <p class="text-lg text-slate-500 leading-relaxed mb-10 max-w-md">
                @auth Pilih alat yang kamu butuhkan di katalog bawah dan ajukan peminjaman sekarang.
                @else Kelola peminjaman barang praktik, sarana kelas, hingga peralatan olahraga dalam satu aplikasi terpusat. @endauth
            </p>
            <div class="flex gap-4">
                @auth
                    <a href="#katalog" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold hover:scale-105 transition shadow-2xl shadow-blue-200">
                        Cari Alat Praktik
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold hover:scale-105 transition shadow-2xl shadow-blue-200">
                        Mulai Pinjam Sekarang
                    </a>
                @endauth
                <a href="#prosedur" class="bg-white border border-slate-200 text-slate-600 px-8 py-4 rounded-2xl font-bold hover:bg-slate-50 transition text-center">
                    Lihat Prosedur
                </a>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
            <div class="relative bg-white p-4 rounded-[2.5rem] shadow-2xl border border-slate-100 transform rotate-2 hover:rotate-0 transition duration-500">
                <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80&w=800" 
                     alt="Student Working" 
                     class="rounded-[2rem] w-full h-[450px] object-cover">
                
                <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl flex items-center gap-4 border border-slate-50">
                    <div class="bg-green-100 p-3 rounded-xl">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider leading-none mb-1">Status Alat</p>
                        <p class="text-lg font-black text-slate-800 leading-none">Siap Dipinjam</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-8 mb-24 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition group">
            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <h3 class="text-xl font-extrabold mb-3">Cek Ketersediaan</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Lihat stok alat secara real-time tanpa harus ke gudang sarana.</p>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition group">
            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="text-xl font-extrabold mb-3">Booking Online</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Ajukan peminjaman lewat HP dan ambil barang saat jam istirahat.</p>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition group">
            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-xl font-extrabold mb-3">Riwayat Jelas</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Semua data pengembalian tercatat rapi, aman dari denda terlambat.</p>
        </div>
    </section>

    <section id="prosedur" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-bold uppercase tracking-widest text-xs">Langkah Mudah</span>
                <h2 class="text-4xl font-black text-slate-900 mt-2">Prosedur Peminjaman</h2>
                <p class="text-slate-500 mt-4 max-w-xl mx-auto">Ikuti 4 langkah sederhana berikut untuk meminjam sarana dan prasarana sekolah secara resmi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 relative">
                <div class="text-center group">
                    <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-blue-200 group-hover:scale-110 transition duration-300">
                        <span class="text-2xl font-bold">01</span>
                    </div>
                    <h4 class="font-bold text-lg mb-2 text-slate-800">Cari Barang</h4>
                    <p class="text-sm text-slate-500 leading-relaxed">Pilih alat yang kamu butuhkan melalui katalog alat kami di bawah.</p>
                </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-white border-2 border-blue-600 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                        <span class="text-2xl font-bold">02</span>
                    </div>
                    <h4 class="font-bold text-lg mb-2 text-slate-800">Ajukan Pinjam</h4>
                    <p class="text-sm text-slate-500 leading-relaxed">Klik tombol pinjam dan isi formulir serta lama peminjaman.</p>
                </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-white border-2 border-blue-600 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                        <span class="text-2xl font-bold">03</span>
                    </div>
                    <h4 class="font-bold text-lg mb-2 text-slate-800">Ambil Alat</h4>
                    <p class="text-sm text-slate-500 leading-relaxed">Datangi petugas sarpras untuk verifikasi dan pengambilan fisik.</p>
                </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-white border-2 border-blue-600 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                        <span class="text-2xl font-bold">04</span>
                    </div>
                    <h4 class="font-bold text-lg mb-2 text-slate-800">Kembalikan</h4>
                    <p class="text-sm text-slate-500 leading-relaxed">Pastikan alat kembali tepat waktu dan dalam kondisi baik.</p>
                </div>
            </div>

            <div class="mt-20 bg-slate-50 p-8 rounded-[2rem] border border-dashed border-slate-200 flex flex-col md:flex-row items-center gap-6">
                <div class="bg-yellow-100 p-4 rounded-2xl text-yellow-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h5 class="font-bold text-slate-800">Catatan Penting</h5>
                    <p class="text-sm text-slate-500">Jangan lupa membawa **Kartu Pelajar** saat pengambilan barang untuk verifikasi identitas oleh petugas Lab/Sarpras.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="katalog" class="max-w-7xl mx-auto px-8 py-24 pb-32">
        <div class="mb-16">
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Katalog Inventaris</h2>
            <p class="text-slate-500 mt-2">Cari kebutuhan praktik berdasarkan kategori.</p>
        </div>

        @foreach($categories as $category)
            @if($category->barangs->count() > 0)
            <div class="mb-16">
                <div class="flex items-center gap-4 mb-8">
                    <h3 class="text-xs font-black text-blue-600 uppercase tracking-[0.2em] bg-blue-50 px-4 py-2 rounded-lg border border-blue-100">
                        {{ $category->name }}
                    </h3>
                    <div class="h-[1px] bg-slate-200 flex-grow"></div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
                    @foreach($category->barangs as $barang)
                    <div class="group bg-white rounded-[2rem] border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden flex flex-col">
                        <div class="relative h-44 bg-slate-50/50 p-6 flex items-center justify-center">
                            @if($barang->gambar && count($barang->gambar) > 0)
                                <img src="{{ asset('storage/' . $barang->gambar[0]) }}" 
                                     class="max-w-full max-h-full object-contain drop-shadow-md group-hover:scale-110 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-10 h-10 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-blue-700 text-[10px] font-black rounded-full shadow-sm border border-slate-100">
                                    {{ $barang->stok }} Unit
                                </span>
                            </div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <span class="text-[9px] font-bold text-blue-500/80 uppercase tracking-widest mb-1">{{ $barang->merek ?? 'Umum' }}</span>
                            <h4 class="text-sm font-bold text-slate-800 mb-5 line-clamp-2 min-h-[40px] group-hover:text-blue-600 transition">{{ $barang->nama_barang }}</h4>
                            
                            @auth
                                <a href="#" class="mt-auto flex items-center justify-center gap-2 w-full py-3 bg-slate-900 text-white rounded-xl font-bold text-[10px] hover:bg-blue-600 transition-all uppercase tracking-wider">
                                    Pinjam Alat
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="mt-auto flex items-center justify-center gap-2 w-full py-3 bg-slate-200 text-slate-500 rounded-xl font-bold text-[10px] hover:bg-blue-600 hover:text-white transition-all uppercase tracking-wider">
                                    Login Untuk Pinjam
                                </a>
                            @endauth
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </section>

    <footer class="bg-slate-900 text-slate-400 py-20">
    <div class="max-w-7xl mx-auto px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-blue-600 p-2 rounded-xl">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-white uppercase">SISAPRAS</span>
                </div>
                <p class="text-sm leading-relaxed mb-6">
                    Sistem Informasi Sarana dan Prasarana Sekolah. Memudahkan manajemen inventaris dan peminjaman alat secara digital dan transparan.
                </p>
            </div>

            <div>
                <h5 class="text-white font-bold mb-6 italic">Menu Utama</h5>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="/" class="hover:text-blue-400 transition">Beranda</a></li>
                    <li><a href="#prosedur" class="hover:text-blue-400 transition">Prosedur Pinjam</a></li>
                    <li><a href="#katalog" class="hover:text-blue-400 transition">Katalog Alat</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition">Masuk Akun</a></li>
                </ul>
            </div>

            <div>
                <h5 class="text-white font-bold mb-6 italic">Hubungi Kami</h5>
                <ul class="space-y-4 text-sm leading-relaxed">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Gedung Sarana & Prasarana, SMK Negeri...</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>sarpras@smk...sch.id</span>
                    </li>
                </ul>
            </div>

            <div>
                <h5 class="text-white font-bold mb-6 italic">Status Layanan</h5>
                <div class="bg-slate-800 p-4 rounded-2xl border border-slate-700">
                    <div class="flex items-center gap-2 mb-2 text-green-400">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                        <span class="text-xs font-bold uppercase tracking-wider">Sistem Online</span>
                    </div>
                    <p class="text-[10px] text-slate-500 leading-tight italic">
                        Petugas sarpras tersedia di jam sekolah (07:00 - 15:30 WIB).
                    </p>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4 text-xs">
            <p>&copy; 2026 Sisapras Digital. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>