<?php

namespace App\Http\Controllers;

use App\Models\Kategori; // INI WAJIB ADA
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function create(Request $r)
    {
        // Tambahkan validasi agar tidak kosong
        $r->validate([
            'nama_kategori' => 'required'
        ]);

        Kategori::create($r->all());
        return response()->json(['message' => 'Kategori ditambahkan'], 200);
    }

    public function read()
    {
        return response()->json(Kategori::all(), 200);
    }

    public function update(Request $r, $id) 
{

{
    // Cari dulu datanya, kalau tidak ada tidak akan error 500
    $kategori = Kategori::find($id);
    
    if (!$kategori) {
        return response()->json(['message' => 'ID Kategori tidak ditemukan'], 404);
    }

    $kategori->update([
        'nama_kategori' => $r->nama_kategori
    ]);

    return response()->json(['message' => 'Kategori diupdate'], 200);
}
    return response()->json(['message' => 'Kategori diupdate'], 200);
}

    public function delete($id) 
    {
        Kategori::destroy($id);
        return response()->json(['message' => 'Kategori dihapus'], 200);
    }
}