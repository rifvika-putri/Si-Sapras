<x-app-layout>
    <div class="p-6">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
            {{-- Header --}}
            <div class="p-8 bg-gradient-to-r from-slate-50 to-white border-b flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black text-slate-800">Data Peminjaman</h2>
                    <p class="text-slate-500 text-sm">Pantau semua transaksi peminjaman barang di sini.</p>
                </div>
            </div>

            <div class="p-4">
                <table class="w-full text-left border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-slate-400 text-xs uppercase tracking-widest">
                            <th class="px-6 py-3">Peminjam</th>
                            <th class="px-6 py-3">Barang</th>
                            <th class="px-6 py-3">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjamans as $p)
                        <tr class="bg-slate-50 hover:bg-slate-100 transition">
                            <td class="px-6 py-4 rounded-l-2xl font-bold text-slate-800">
                                {{ $p->user->name }} {{-- Memanggil relasi user --}}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-600">
                                {{ $p->barang->nama_barang }} {{-- Memanggil relasi barang --}}
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-sm">
                                {{ $p->tgl_pinjam->format('d M Y') }} {{-- Berhasil karena sudah di-cast di Model --}}
                            </td>
                            <td class="px-6 py-4 rounded-r-2xl text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                    {{ $p->status == 'pending' ? 'bg-amber-100 text-amber-600' : '' }}
                                    {{ $p->status == 'dipinjam' ? 'bg-blue-100 text-blue-600' : '' }}
                                    {{ $p->status == 'kembali' ? 'bg-emerald-100 text-emerald-600' : '' }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>