<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
{
    // Mengambil data peminjaman
    $peminjamans = \App\Models\Peminjaman::with(['user', 'barang'])->latest()->get();
    
    // Mengarahkan ke file resources/views/peminjaman/index.blade.php
    return view( 'peminjaman.index', compact('peminjamans'));
}

public function pengembalian()
{
    // Mengambil data yang statusnya sudah 'kembali'
    $pengembalians = \App\Models\Peminjaman::with(['user', 'barang'])
        ->where('status', 'kembali')
        ->latest()
        ->get();

    return view('peminjaman.pengembalian', compact('pengembalians'));
}

public function kembalikan(Request $request, $id)
{
    $peminjaman = \App\Models\Peminjaman::findOrFail($id);
    
    $dendaPerHari = 5000; // Nominal denda
    $totalDenda = 0;
    $tglSekarang = now();
    $tglDeadline = \Carbon\Carbon::parse($peminjaman->tgl_kembali_seharusnya);

    // Cek jika terlambat
    if ($tglSekarang->gt($tglDeadline)) {
        $selisihHari = $tglSekarang->diffInDays($tglDeadline);
        $totalDenda = $selisihHari * $dendaPerHari;
    }

    $peminjaman->update([
        'tgl_kembali_sebenarnya' => $tglSekarang,
        'status' => 'kembali',
        'denda' => $totalDenda,
        'kondisi_kembali' => 'Baik'
    ]);

    // Kembalikan stok ke tabel barang
    $peminjaman->barang->increment('stok', $peminjaman->jumlah_pinjam);

    return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan!');
}
}
