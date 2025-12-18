<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function create(Request $r)
    {
        // Masukkan 'nama_produk' dan 'kategori_id' ke dalam list only
        Produk::create($r->only(['nama_produk', 'harga', 'stok', 'kategori_id']));
        
        return response()->json(['message' => 'Produk ditambahkan']);
    }

    public function read()
    {
        return response()->json(Produk::all());
    }

    public function update(Request $r, $id) // Tambahkan parameter $id
    {
        Produk::where('id', $id)
            ->update($r->only(['nama_produk', 'harga', 'stok', 'kategori_id']));

        return response()->json(['message' => 'Produk diupdate']);
    }

    public function delete($id) // Tambahkan parameter $id
    {
        Produk::where('id', $id)->delete();
        return response()->json(['message' => 'Produk dihapus']);
    }
}