<x-app-layout>
    <div class="p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Barang</p>
                <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $totalBarang }} <span class="text-sm font-normal text-slate-400">Unit</span></h3>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                <p class="text-blue-500 text-xs font-bold uppercase tracking-wider">Sedang Dipinjam</p>
                <h3 class="text-3xl font-black text-blue-600 mt-1">{{ $sedangDipinjam }} <span class="text-sm font-normal text-blue-400">Alat</span></h3>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                <p class="text-red-500 text-xs font-bold uppercase tracking-wider">Terlambat</p>
                <h3 class="text-3xl font-black text-red-600 mt-1">{{ $terlambat }} <span class="text-sm font-normal text-red-400">Peminjam</span></h3>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">⚠️ Deadline Terdekat</h2>
                    <p class="text-xs text-slate-400">Daftar peminjaman yang harus segera dikembalikan</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Peminjam</th>
                            <th class="px-6 py-4">Alat</th>
                            <th class="px-6 py-4 text-center">Batas Kembali</th>
                            <th class="px-6 py-4 text-center">Sisa Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($deadlineMendesak as $p)
                        <tr class="hover:bg-slate-50/30 transition">
                            <td class="px-6 py-4 font-bold text-slate-700">{{ $p->user->name }}</td>
                            <td class="px-6 py-4 text-slate-500 text-sm">{{ $p->barang->nama_barang }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-medium text-slate-600">{{ $p->tgl_kembali_seharusnya->format('d M Y') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php $diff = now()->diffInDays($p->tgl_kembali_seharusnya, false); @endphp
                                @if($diff < 0)
                                    <span class="px-3 py-1 bg-red-100 text-red-600 rounded-lg text-[10px] font-black uppercase">Telat {{ abs($diff) }} Hari</span>
                                @else
                                    <span class="px-3 py-1 bg-amber-100 text-amber-600 rounded-lg text-[10px] font-black uppercase">{{ $diff }} Hari Lagi</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-400 italic text-sm">Belum ada peminjaman aktif saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
