<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    // BARIS INI WAJIB: Supaya Laravel tidak mencari 'pelanggans'
    protected $table = 'pelanggan'; 

    public $timestamps = false;

    // Pastikan fillable sesuai dengan kolom yang ada di database
    protected $fillable = ['nama_pelanggan', 'email', 'telepon', 'alamat'];
}