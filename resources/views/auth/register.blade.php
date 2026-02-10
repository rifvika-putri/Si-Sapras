<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SISAPRAS DIGITAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50">

    <div class="min-h-screen flex items-center justify-center p-4 md:p-8">
        <div class="max-w-6xl w-full bg-white rounded-[2.5rem] shadow-2xl shadow-blue-100 overflow-hidden flex flex-col md:flex-row border border-slate-100">
            
            <div class="hidden md:flex md:w-2/5 bg-blue-600 p-12 flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500 rounded-full -mr-20 -mt-20 opacity-50"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-white rounded-full -ml-16 -mb-16 opacity-10"></div>
                
                <div class="relative z-10">
                    <div class="bg-white/20 backdrop-blur-md p-3 rounded-2xl inline-block mb-8 border border-white/20">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <h2 class="text-4xl font-black text-white leading-tight uppercase tracking-tighter">GABUNG<br>SISAPRAS.</h2>
                    <div class="w-12 h-1.5 bg-white/30 mt-4 rounded-full"></div>
                </div>

                <div class="relative z-10">
                    <p class="text-blue-100 text-lg font-medium leading-relaxed italic opacity-90">
                        "Satu langkah lagi untuk kemudahan akses fasilitas sekolah secara digital."
                    </p>
                </div>
            </div>

            <div class="w-full md:w-3/5 p-8 md:p-14 bg-white">
                <div class="mb-8 text-center md:text-left">
                    <h3 class="text-3xl font-black text-slate-800 tracking-tight">Buat Akun Baru</h3>
                    <p class="text-slate-400 text-sm mt-2 font-semibold uppercase tracking-wider">Lengkapi Data Diri Siswa</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                                placeholder="Masukkan nama sesuai raport">
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Email Sekolah</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                                placeholder="contoh@smk.sch.id">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">No. WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                                placeholder="0812xxxx">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Kelas / Jurusan</label>
                            <input type="text" name="class" value="{{ old('class') }}" required
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                                placeholder="Contoh: XII PPLG 1">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">NISN</label>
                            <input type="text" name="nisn" value="{{ old('nisn') }}" required
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                                placeholder="Nomor Induk Siswa Nasional">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Kata Sandi</label>
                            <input type="password" name="password" required
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                                placeholder="••••••••">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Konfirmasi Sandi</label>
                            <input type="password" name="password_confirmation" required
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-blue-200 transition-all hover:scale-[1.01] active:scale-95">
                        Daftar Akun Sekarang
                    </button>

                    <p class="text-center mt-6">
                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="block mt-1 text-xs font-black text-blue-600 hover:text-blue-800 uppercase tracking-widest transition">Kembali ke Login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

</body>
</html>