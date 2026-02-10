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

    <div class="p-6">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
            <div class="p-8 bg-gradient-to-r from-slate-50 to-white border-b flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight">Manajemen Kategori</h2>
                    <p class="text-slate-500 text-sm mt-1 font-medium">Tambahkan kategori sebelum menginput alat/barang.</p>
                </div>
                
                <form action="{{ route('category.store') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="nama_kategori" placeholder="Nama Kategori Baru..." 
                           class="rounded-2xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-all" required>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-2xl font-bold hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-200 transition-all active:scale-95">
                        + Tambah
                    </button>
                </form>
            </div>

            <div class="p-4">
                <table class="w-full text-left border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-slate-400 text-xs uppercase tracking-widest">
                            <th class="px-6 py-3 font-black">No</th>
                            <th class="px-6 py-3 font-black">Nama Kategori</th>
                            <th class="px-6 py-3 text-center font-black">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                        <tr class="bg-slate-50 hover:bg-slate-100/80 transition-all group">
                            <td class="px-6 py-4 rounded-l-2xl font-bold text-slate-400 group-hover:text-blue-600 transition-colors">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $cat->nama_kategori }}</td>
                            <td class="px-6 py-4 rounded-r-2xl text-center">
                                <form action="{{ route('category.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-50 p-2 rounded-xl text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        🗑️ <span class="text-xs font-bold ml-1 uppercase">Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-16">
                                <div class="flex flex-col items-center">
                                    <span class="text-5xl mb-4">empty</span>
                                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Belum ada kategori yang tersedia.</p>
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