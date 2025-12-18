<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;

// Semua rute dibuat bebas akses supaya Postman langsung jalan
Route::post('/login', [AuthController::class, 'login']);

// Rute Produk
Route::post('/produk/create', [ProdukController::class, 'create']);
Route::get('/produk/read', [ProdukController::class, 'read']);
Route::put('/produk/update/{id}', [ProdukController::class, 'update']);
Route::delete('/produk/delete/{id}', [ProdukController::class, 'delete']);

// Rute Kategori
Route::post('/kategori/create', [KategoriController::class, 'create']);
Route::get('/kategori/read', [KategoriController::class, 'read']);
Route::put('/kategori/update/{id}', [KategoriController::class, 'update']);
Route::delete('/kategori/delete/{id}', [KategoriController::class, 'delete']);

// Rute Pelanggan
Route::post('/pelanggan/create', [PelangganController::class, 'create']);
Route::get('/pelanggan/read', [PelangganController::class, 'read']);
Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update']);
Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'delete']);