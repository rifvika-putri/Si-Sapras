<x-app-layout>
    <div class="p-6">
        <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl p-8 border border-slate-100">
            <h2 class="text-2xl font-black text-slate-800 mb-6 flex items-center">
                <span class="bg-blue-600 text-white p-2 rounded-xl mr-3">✏️</span> Edit Barang: {{ $barang->kode_barang }}
            </h2>

            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" class="w-full rounded-2xl border-slate-200" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                        <select name="category_id" class="w-full rounded-2xl border-slate-200" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $barang->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Merek</label>
                        <input type="text" name="merek" value="{{ $barang->merek }}" class="w-full rounded-2xl border-slate-200" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah Stok</label>
                        <input type="number" name="stok" value="{{ $barang->stok }}" class="w-full rounded-2xl border-slate-200" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kondisi</label>
                        <select name="kondisi" class="w-full rounded-2xl border-slate-200">
                            <option value="Baik" {{ $barang->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak" {{ $barang->kondisi == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                            <option value="Perlu Perbaikan" {{ $barang->kondisi == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex space-x-3">
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-2xl font-bold shadow-lg hover:bg-blue-700 transition-all">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('barang.index') }}" class="bg-slate-100 text-slate-600 px-8 py-3 rounded-2xl font-bold hover:bg-slate-200 transition-all">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>