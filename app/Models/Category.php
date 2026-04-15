<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Tambahkan ini agar field bisa diisi massal
    protected $fillable = ['name', 'slug', 'image', 'description', 'sort_order'];

    /**
     * Relasi ke model Gallery (Satu Kategori punya banyak Gambar)
     */
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}