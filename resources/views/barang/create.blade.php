<x-app-layout>
    <div class="p-6">
        <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl p-8 border border-slate-100">
            <h2 class="text-2xl font-black text-slate-800 mb-6 flex items-center">
                <span class="bg-blue-600 text-white p-2 rounded-xl mr-3">📦</span> Tambah Alat Baru
            </h2>

            <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Input Nama, Kategori, Merek, Stok, Kondisi (Sama seperti sebelumnya) --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Barang</label>
                        <input type="text" name="nama_barang" class="w-full rounded-2xl border-slate-200 focus:ring-blue-500" placeholder="Contoh: Laptop Asus" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                        <select name="category_id" class="w-full rounded-2xl border-slate-200 focus:ring-blue-500" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Merek</label>
                        <input type="text" name="merek" class="w-full rounded-2xl border-slate-200 focus:ring-blue-500" placeholder="Contoh: ROG" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah Stok</label>
                        <input type="number" name="stok" class="w-full rounded-2xl border-slate-200 focus:ring-blue-500" placeholder="0" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kondisi</label>
                        <select name="kondisi" class="w-full rounded-2xl border-slate-200">
                            <option value="Baik">Baik</option>
                            <option value="Rusak">Rusak</option>
                            <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                        </select>
                    </div>

                    {{-- Bagian Upload & Preview Gambar --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Upload Gambar Barang (Maks 3)</label>
                        <div class="border-2 border-dashed border-slate-200 rounded-3xl p-6 bg-slate-50 hover:border-blue-400 transition-colors">
                            <input type="file" name="gambar[]" id="imageInput" multiple accept="image/*" 
                                   class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-all cursor-pointer">
                            
                            {{-- Container untuk Preview --}}
                            <div id="previewContainer" class="grid grid-cols-3 gap-4 mt-4">
                                {{-- Preview akan muncul di sini via JS --}}
                            </div>

                            <p class="mt-2 text-[10px] text-slate-400 font-medium italic">
                                * Pilih maksimal 3 file gambar sekaligus (Format: JPG, PNG, JPEG)
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex space-x-3">
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-2xl font-bold shadow-lg hover:bg-blue-700 transition-all">
                        Simpan Barang
                    </button>
                    <a href="{{ route('barang.index') }}" class="bg-slate-100 text-slate-600 px-8 py-3 rounded-2xl font-bold hover:bg-slate-200 transition-all">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Script JavaScript untuk Preview --}}
    <script>
        const imageInput = document.getElementById('imageInput');
        const previewContainer = document.getElementById('previewContainer');

        imageInput.addEventListener('change', function() {
            previewContainer.innerHTML = ''; // Reset preview
            const files = Array.from(this.files).slice(0, 3); // Ambil maks 3 file

            files.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative aspect-square rounded-2xl overflow-hidden border border-slate-200 shadow-sm';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    previewContainer.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
    </script>
</x-app-layout>