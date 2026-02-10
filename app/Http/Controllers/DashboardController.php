<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    // Mengambil TOTAL STOK dari semua data di tabel barangs
    $totalBarang = \App\Models\Barang::sum('stok');

    // Menghitung jumlah transaksi yang statusnya masih 'dipinjam'
    $sedangDipinjam = \App\Models\Peminjaman::where('status', 'dipinjam')->count();

    // Menghitung yang statusnya 'dipinjam' TAPI tgl_kembali_seharusnya sudah lewat dari hari ini
    $terlambat = \App\Models\Peminjaman::where('status', 'dipinjam')
                    ->where('tgl_kembali_seharusnya', '<', now())
                    ->count();

    // Data untuk tabel (Urutkan dari yang paling mau abis tengat waktunya)
    $deadlineMendesak = \App\Models\Peminjaman::with(['user', 'barang'])
                        ->where('status', 'dipinjam')
                        ->orderBy('tgl_kembali_seharusnya', 'asc')
                        ->take(5)
                        ->get();

    return view('dashboard', compact('totalBarang', 'sedangDipinjam', 'terlambat', 'deadlineMendesak'));
}
}