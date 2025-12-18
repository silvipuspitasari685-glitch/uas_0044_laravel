<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk'; // Pastikan nama tabel benar

    // Tambahkan kategori_id di sini:
    protected $fillable = [
        'nama_produk', 
        'harga', 
        'stok', 
        'kategori_id'
    ];
}