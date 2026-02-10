<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'nama_barang', 
        'kode_barang',
        'category_id', 
        'merek', 
        'stok', 
        'kondisi', 
        'gambar'
    ];

    protected $casts = [
        'gambar' => 'array',
    ];

    public function category()
    {
        // Pastikan 'category_id' sesuai dengan nama kolom di database kamu.
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}