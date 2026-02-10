<x-app-layout>
    <div class="p-8">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
            <div class="p-8 bg-gradient-to-r from-emerald-50 to-white border-b flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black text-slate-800">Histori Pengembalian</h2>
                    <p class="text-slate-500 text-sm">Daftar barang yang sudah dikembalikan ke gudang.</p>
                </div>
                <div class="bg-emerald-500/10 p-3 rounded-2xl">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                </div>
            </div>

            <div class="p-6">
                <table class="w-full text-left border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-slate-400 text-xs uppercase tracking-[0.2em]">
                            <th class="px-6 py-3">Peminjam</th>
                            <th class="px-6 py-3">Barang</th>
                            <th class="px-6 py-3 text-center">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-center">Tgl Kembali</th>
                            <th class="px-6 py-3">Kondisi</th>
                            <th class="px-6 py-3 text-center">Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengembalians as $p)
                        <tr class="bg-slate-50 hover:bg-slate-100 transition duration-300">
                            <td class="px-6 py-4 rounded-l-2xl">
                                <span class="font-bold text-slate-800 block">{{ $p->user->name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $p->kode_peminjaman }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-700">{{ $p->barang->nama_barang }}</span>
                                <span class="text-[10px] text-blue-500 block">{{ $p->jumlah_pinjam }} Unit</span>
                            </td>
                            <td class="px-6 py-4 text-center text-slate-500 text-sm">
                                {{ $p->tgl_pinjam->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-emerald-600 font-bold text-sm">
                                    {{ $p->tgl_kembali_sebenarnya ? $p->tgl_kembali_sebenarnya->format('d/m/Y') : '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 rounded-r-2xl">
                                <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-[10px] font-black uppercase">
                                    {{ $p->kondisi_kembali ?? 'BAIK' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                            @if($p->denda > 0)
                                <span class="px-3 py-1 bg-red-100 text-red-600 rounded-lg font-bold text-xs">
                                    Rp {{ number_format($p->denda, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-emerald-500 font-bold text-xs">Rp 0</span>
                            @endif
                        </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-slate-400 italic">Belum ada data pengembalian.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>