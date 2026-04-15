<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    // Field yang boleh diisi (Mass Assignment)
    // Pastikan diakhiri dengan titik koma (;)
    protected $fillable = [
        'category_id', 
        'image', 
        'title', 
        'description'
    ];

    /**
     * Relasi balik ke Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}