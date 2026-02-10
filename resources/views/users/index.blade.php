<x-app-layout>
    @if (session('success'))
        <div x-data="{ show: true }" 
             x-init="setTimeout(() => show = false, 3000)" 
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-10"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-10"
             class="fixed top-5 right-5 z-[100] w-80">
            <div class="p-4 bg-emerald-500 text-white rounded-2xl flex items-center shadow-2xl border border-emerald-400">
                <span class="mr-3 bg-white/20 p-2 rounded-xl">✅</span>
                <div class="flex-1">
                    <p class="font-bold text-sm">Berhasil!</p>
                    <p class="text-xs text-emerald-50 text-opacity-90">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="text-white/50 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
    @endif
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-slate-100 overflow-hidden">
            <div class="p-8 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight">Manajemen Pengguna</h2>
                    <p class="text-slate-500 text-sm mt-1 flex items-center font-medium">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2 animate-pulse"></span>
                        {{ $users->count() }} Petugas & Peminjam terdaftar
                    </p>
                </div>
                <a href="{{ route('users.create') }}" class="bg-[#1e40af] hover:bg-blue-800 text-white px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-blue-200 flex items-center group">
                    <span class="mr-2 text-xl group-hover:rotate-90 transition-transform duration-300">+</span> 
                    Tambah User
                </a>
            </div>

            <div class="overflow-x-auto px-4 pb-4">
                <table class="w-full text-left border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-slate-400 text-sm uppercase tracking-widest">
                            <th class="px-6 py-4 font-black">No</th>
                            <th class="px-6 py-4 font-black">Nama Lengkap</th>
                            <th class="px-6 py-4 font-black">Email</th>
                            <th class="px-6 py-4 font-black">Role</th>
                            <th class="px-6 py-4 font-black text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr class="bg-slate-50/50 hover:bg-slate-100 transition-all group">
                            <td class="px-6 py-4 rounded-l-2xl text-slate-600 font-bold">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-700">{{ $user->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-500 font-medium">
                                {{ $user->email }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider
                                    {{ $user->role == 'admin' ? 'bg-indigo-100 text-indigo-600' : 'bg-amber-100 text-amber-600' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 rounded-r-2xl text-center">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('users.edit', $user->id) }}" class="p-2 bg-blue-100 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-colors">
                                        ✏️
                                    </a>
                                   <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-red-100 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-colors">
                                        🗑️
                                    </button>
                                </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-20">
                                <div class="flex flex-col items-center">
                                    <span class="text-5xl mb-4">📂</span>
                                    <p class="text-slate-400 font-bold text-lg">Wah, belum ada data user nih!</p>
                                    <p class="text-slate-300 text-sm">Klik tombol "Tambah User" di atas untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>