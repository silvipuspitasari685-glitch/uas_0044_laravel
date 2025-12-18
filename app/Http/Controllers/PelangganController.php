<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan; // Pastikan model Pelanggan sudah ada
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // CREATE
    public function create(Request $r)
{
    // Sesuaikan validasi dengan nama di Postman dan DB
    $r->validate([
        'nama_pelanggan' => 'required',
        'email' => 'required',
        'telepon' => 'required', // Ganti no_hp jadi telepon
        'alamat' => 'required'
    ]);

    $data = Pelanggan::create([
        'nama_pelanggan' => $r->nama_pelanggan,
        'email' => $r->email,
        'telepon' => $r->telepon, // Ganti no_hp jadi telepon
        'alamat' => $r->alamat
    ]);

    return response()->json(['message' => 'Pelanggan berhasil ditambahkan', 'data' => $data], 200);
}

    // READ
    public function read()
    {
        return response()->json(Pelanggan::all(), 200);
    }

    // UPDATE
    public function update(Request $r, $id)
    {
        $pelanggan = Pelanggan::find($id);
        if (!$pelanggan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $pelanggan->update($r->all());
        return response()->json(['message' => 'Pelanggan berhasil diupdate'], 200);
    }

    // DELETE
    public function delete($id)
    {
        $pelanggan = Pelanggan::find($id);
        if (!$pelanggan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $pelanggan->delete();
        return response()->json(['message' => 'Pelanggan berhasil dihapus'], 200);
    }
}