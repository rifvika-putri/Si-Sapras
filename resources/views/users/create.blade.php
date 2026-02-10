<x-app-layout>
    <div class="p-6">
        <div class="mb-6">
            <a href="{{ route('users.index') }}" class="text-slate-500 hover:text-[#1e40af] flex items-center font-bold transition-colors">
                <span class="mr-2">⬅️</span> Kembali ke Daftar Pengguna
            </a>
        </div>

        <div class="max-w-2xl bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-slate-100 overflow-hidden">
            <div class="p-8 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Tambah Pengguna Baru</h2>
                <p class="text-slate-500 text-sm mt-1 font-medium">Daftarkan petugas atau peminjam baru ke sistem Skanic</p>
            </div>

            <form action="{{ route('users.store') }}" method="POST" class="p-8 space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Masukkan nama lengkap..." 
                            class="w-full bg-slate-50 border-slate-100 rounded-2xl py-3 px-4 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" required>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                        <input type="email" name="email" placeholder="contoh@skanic.com" 
                            class="w-full bg-slate-50 border-slate-100 rounded-2xl py-3 px-4 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" required>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Password Baru</label>
                        <input type="password" name="password" placeholder="Minimal 8 karakter..." 
                            class="w-full bg-slate-50 border-slate-100 rounded-2xl py-3 px-4 text-slate-700 font-medium focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" required>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Akses Sistem (Role)</label>
                        <select name="role" class="w-full bg-slate-50 border-slate-100 rounded-2xl py-3 px-4 text-slate-700 font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            <option value="admin">ADMIN (Administrator)</option>
                            <option value="petugas">PETUGAS (Staff/Operator)</option>
                    </select>
                </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-[#1e40af] hover:bg-blue-800 text-white py-4 rounded-2xl font-black text-sm uppercase tracking-widest transition-all shadow-lg shadow-blue-200 flex items-center justify-center group">
                        <span>Simpan Pengguna</span>
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>