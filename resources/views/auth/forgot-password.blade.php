<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - SISAPRAS DIGITAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50">

    <div class="min-h-screen flex items-center justify-center p-4 md:p-8">
        <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl shadow-blue-100 overflow-hidden border border-slate-100">
            
            <div class="bg-blue-600 p-10 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500 rounded-full -mr-10 -mt-10 opacity-50"></div>
                <div class="relative z-10">
                    <div class="bg-white/20 backdrop-blur-md p-3 rounded-2xl inline-block mb-4 border border-white/20">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-black text-white uppercase tracking-tighter">Reset Sandi</h2>
                </div>
            </div>

            <div class="p-8 md:p-10">
                <div class="mb-8 text-center">
                    <p class="text-slate-500 text-sm font-medium leading-relaxed">
                        Lupa kata sandi? Jangan khawatir. Masukkan email sekolah Anda dan kami akan mengirimkan link pemulihan.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-2xl">
                        <p class="text-sm text-green-600 font-bold text-center">
                            {{ session('status') }}
                        </p>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-8">
                        <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 ml-1">Email Terdaftar</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                            class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all outline-none font-bold text-slate-700 placeholder-slate-300 shadow-sm"
                            placeholder="nama@smk.sch.id">
                        @error('email')
                            <p class="text-red-500 text-xs mt-2 font-bold ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-blue-200 transition-all hover:scale-[1.02] active:scale-95 mb-6">
                        Kirim Link Reset
                    </button>

                    <a href="{{ route('login') }}" class="flex items-center justify-center text-xs font-black text-slate-400 hover:text-blue-600 uppercase tracking-widest transition group">
                        <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali Ke Login
                    </a>
                </form>
            </div>
        </div>
    </div>

</body>
</html>