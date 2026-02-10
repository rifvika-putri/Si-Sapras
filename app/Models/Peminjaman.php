<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel tidak mencari 'peminjamen'
    protected $table = 'peminjamans'; 

    protected $fillable = [
        'kode_peminjaman', 'user_id', 'barang_id', 'jumlah_pinjam', 
        'tgl_pinjam', 'tgl_kembali_seharusnya', 'status', 'keperluan', 
        'kondisi_pinjam', 'kondisi_kembali', 'denda' // Pastikan denda sudah masuk sini
    ];

    /**
     * Menentukan tipe data kolom tanggal agar otomatis dikonversi menjadi Carbon
     */
    protected $casts = [
        'tgl_pinjam' => 'datetime',
        'tgl_kembali_seharusnya' => 'datetime',
        'tgl_kembali_sebenarnya' => 'datetime',
    ];

    /**
     * Relasi: Peminjaman ini dilakukan oleh siapa (User)?
     * Menghubungkan user_id ke tabel users
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Barang apa yang dipinjam dalam transaksi ini?
     * Menghubungkan barang_id ke tabel barangs
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}