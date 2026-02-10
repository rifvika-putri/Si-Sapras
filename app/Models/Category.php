<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Tambahkan baris ini
    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}