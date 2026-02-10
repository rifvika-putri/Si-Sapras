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
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight">Pengelolaan Barang</h2>
                    <p class="text-slate-500 text-sm mt-1 font-medium">
                        {{ $barangs->count() }} Total alat terdata di sistem
                    </p>
                </div>
                <a href="{{ route('barang.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-lg flex items-center">
                    <span class="mr-2 text-xl">+</span> Tambah Alat
                </a>
            </div>

            <div class="overflow-x-auto p-4">
                <table class="w-full text-left border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-slate-400 text-xs uppercase tracking-widest">
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Kode</th>
                            <th class="px-6 py-4">Nama Barang</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Stok</th>
                            <th class="px-6 py-4">Kondisi</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $barang)
                        <tr class="bg-slate-50 hover:bg-slate-100 transition-all">
                            <td class="px-6 py-4 rounded-l-2xl font-bold text-slate-600">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg text-xs font-black">{{ $barang->kode_barang }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-700">{{ $barang->nama_barang }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $barang->category->nama_kategori ?? 'Tanpa Kategori' }}</td>
                            <td class="px-6 py-4 font-bold">{{ $barang->stok }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $barang->kondisi == 'Baik' ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }}">
                                    {{ $barang->kondisi }}
                                </span>
                            </td>
                            <td class="px-6 py-4 rounded-r-2xl text-center">
                                <div class="flex justify-center space-x-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('barang.edit', $barang->id) }}" class="p-2 bg-blue-100 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-colors">
                                    ✏️
                                </a>
                                
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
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
                            <td colspan="7" class="text-center py-10 text-slate-400 font-bold">Belum ada barang terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>