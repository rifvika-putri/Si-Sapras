<x-app-layout>
    <div class="p-6">
        <div class="max-w-2xl bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
            <div class="p-8 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Edit Pengguna</h2>
                <p class="text-slate-500 text-sm mt-1 font-medium">Ubah informasi akun {{ $user->name }}</p>
            </div>

            <form action="{{ route('users.update', $user->id) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="w-full bg-slate-50 border-slate-100 rounded-2xl py-3 px-4 text-slate-700 font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" required>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" class="w-full bg-slate-50 border-slate-100 rounded-2xl py-3 px-4 text-slate-700 font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none" required>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Password Baru (Kosongkan jika tidak ganti)</label>
                        <input type="password" name="password" placeholder="Isi hanya jika ingin ganti password" class="w-full bg-slate-50 border-slate-100 rounded-2xl py-3 px-4 text-slate-700 font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Role</label>
                        <select name="role" class="...">
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>ADMIN</option>
                            <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>PETUGAS</option>
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>USER (Peminjam)</option>
                    </select>
                    </div>
                </div>

                <div class="pt-4 flex space-x-3">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-800 text-white py-4 rounded-2xl font-black text-sm uppercase tracking-widest transition-all shadow-lg shadow-blue-200">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('users.index') }}" class="px-8 py-4 bg-slate-100 text-slate-500 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-slate-200 transition-all">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>