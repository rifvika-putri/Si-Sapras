<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('category')->get();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $categories = Category::all(); 
        return view('barang.create', compact('categories'));
    }

    public function store(Request $request) 
{
    // 1. Validasi
    $request->validate([
        'nama_barang' => 'required',
        'category_id' => 'required',
        'stok'        => 'required|numeric',
        'merek'       => 'required',
        'kondisi'     => 'required',
    ]);

    // 2. Buat Kode Barang (Solusi untuk error image_47af1f.png)
    $count = Barang::count() + 1;
    $kode_otomatis = 'BRG-' . str_pad($count, 5, '0', STR_PAD_LEFT);

    // 3. Proses Gambar (jika ada)
    $dataGambar = [];
    if ($request->hasFile('gambar')) {
        foreach ($request->file('gambar') as $file) {
            $path = $file->store('barang', 'public');
            $dataGambar[] = $path;
        }
    }

    // 4. Eksekusi Simpan
    Barang::create([
        'kode_barang' => $kode_otomatis, 
        'nama_barang' => $request->nama_barang,
        'category_id' => $request->category_id,
        'stok'        => $request->stok,
        'merek'       => $request->merek,
        'kondisi'     => $request->kondisi,
        'gambar'      => $dataGambar, 
    ]);

    return redirect()->route('barang.index')->with('success', 'Barang berhasil disimpan!');
}
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $categories = Category::all();
        return view('barang.edit', compact('barang', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        
        $request->validate([
            'nama_barang' => 'required',
            'category_id' => 'required',
            'stok'        => 'required|numeric',
            'merek'       => 'required',
            'kondisi'     => 'required',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        
        if($barang->gambar) {
            foreach($barang->gambar as $foto) {
                Storage::disk('public')->delete($foto);
            }
        }

        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}