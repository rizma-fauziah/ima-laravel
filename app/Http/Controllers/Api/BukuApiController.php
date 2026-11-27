<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    // Menampilkan semua data buku
    public function index()
    {
        $buku = Buku::all();

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil ditampilkan',
            'jumlah_data' => $buku->count(),
            'data' => $buku
        ], 200);
    }

    // Menambahkan data buku
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|string|unique:bukus,kode_buku',
            'judul_buku' => 'required|string',
            'penulis' => 'required|string',
            'stok' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku = Buku::create($request->all());

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil ditambahkan',
            'data' => $buku
        ], 201);
    }

    // Menampilkan detail buku
    public function show(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan' => 'Detail buku berhasil ditampilkan',
            'data' => $buku
        ], 200);
    }

    // Mengubah data buku
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|string|unique:bukus,kode_buku,' . $id,
            'judul_buku' => 'required|string',
            'penulis' => 'required|string',
            'stok' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku->update($request->all());

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil diperbarui',
            'data' => $buku
        ], 200);
    }

    // Menghapus data buku
    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil dihapus'
        ], 200);
    }
}
