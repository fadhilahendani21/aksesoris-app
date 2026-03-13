<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    public function index(Request $request) {
        $query = Produk::query();

        if ($request->search) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }
        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        $produk = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'total'  => $produk->count(),
            'data'   => $produk
        ]);
    }

    public function show($id) {
        $produk = Produk::find($id);
        if (!$produk) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Produk tidak ditemukan.'
            ], 404);
        }
        return response()->json([
            'status' => 'success',
            'data'   => $produk
        ]);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|in:High Heels,Cushion,Anting,Kalung,Gelang,Baju,Rok',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'bundling'    => 'required|in:Tidak,Anting-Kalung-Gelang,Baju-Rok',
            'foto'        => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()
            ], 422);
        }

        $produk = Produk::create($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil ditambahkan!',
            'data'    => $produk
        ], 201);
    }

    public function update(Request $request, $id) {
        $produk = Produk::find($id);
        if (!$produk) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Produk tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|in:High Heels,Cushion,Anting,Kalung,Gelang,Baju,Rok',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'bundling'    => 'required|in:Tidak,Anting-Kalung-Gelang,Baju-Rok',
            'foto'        => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()
            ], 422);
        }

        $produk->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil diperbarui!',
            'data'    => $produk
        ]);
    }

    public function destroy($id) {
        $produk = Produk::find($id);
        if (!$produk) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Produk tidak ditemukan.'
            ], 404);
        }

        $produk->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil dihapus!'
        ]);
    }
}