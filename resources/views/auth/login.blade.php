<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SISAPRAS DIGITAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50">

    <div class="min-h-screen flex items-center justify-center p-4 md:p-8">
        <div class="max-w-5xl w-full bg-white rounded-[2.5rem] shadow-2xl shadow-blue-100 overflow-hidden flex flex-col md:flex-row border border-slate-100 min-h-[600px]">
            
            <div class="hidden md:flex md:w-1/2 bg-blue-600 p-12 flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500 rounded-full -mr-20 -mt-20 opacity-50"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-white rounded-full -ml-16 -mb-16 opacity-10"></div>
                
                <div class="relative z-10">
                    <div class="bg-white/20 backdrop-blur-md p-3 rounded-2xl inline-block mb-8">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h2 class="text-4xl font-black text-white leading-tight uppercase tracking-tighter">SISAPRAS<br>DIGITAL.</h2>
                    <div class="w-12 h-1.5 bg-white/30 mt-4 rounded-full"></div>
                </div>

                <div class="relative z-10">
                    <p class="text-blue-100 text-lg font-medium leading-relaxed italic opacity-90">
                        "Manajemen sarana prasarana sekolah kini lebih transparan dan mudah."
                    </p>
                </div>
            </div>

            <div class="w-full md:w-1/2 p-8 md:p-14 flex flex-col justify-center bg-white">
                <div class="mb-10">
                    <h3 class="text-3xl font-black text-slate-800 tracking-tight">Selamat Datang!</h3>
                    <p class="text-slate-400 text-sm mt-2 font-semibold uppercase tracking-wider">Silakan Masuk Ke Akun Anda</p>
                </div>

                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-3 rounded-xl border border-green-100">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Email Sekolah</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                            class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                            placeholder="nama@smk.sch.id">
                        @error('email')
                            <p class="text-red-500 text-xs mt-2 font-bold ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <div class="flex justify-between mb-2 ml-1">
                            <label for="password" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kata Sandi</label>
                        </div>
                        <input id="password" type="password" name="password" required 
                            class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                            placeholder="••••••••">
                        @error('password')
                            <p class="text-red-500 text-xs mt-2 font-bold ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between mb-8 px-1">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-slate-200 text-blue-600 focus:ring-blue-500 transition cursor-pointer">
                            <span class="ms-3 text-xs font-black text-slate-400 uppercase tracking-wider group-hover:text-slate-600 transition">Ingat Saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] font-black text-blue-600 hover:text-blue-800 uppercase tracking-widest transition">Lupa Sandi?</a>
                        @endif
                    </div>

                    <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-blue-200 transition-all hover:scale-[1.02] active:scale-95 mb-6">
                        Masuk Sekarang
                    </button>

                    <div class="text-center">
                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">Belum Punya Akun?</span>
                        <a href="{{ route('register') }}" class="block mt-2 text-xs font-black text-blue-600 hover:text-blue-800 uppercase tracking-widest transition">Daftar Akun Baru</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>