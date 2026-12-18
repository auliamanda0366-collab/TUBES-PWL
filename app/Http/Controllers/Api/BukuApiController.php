<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuApiController extends Controller
{
    public function index()
    {
        $buku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->get()
            ->map(function ($item) {
                $item->cover_url = $item->cover ? asset('storage/' . $item->cover) : null;
                return $item;
            });

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diambil',
            'data'    => $buku,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kd_buku'      => 'required|string|max:10|unique:buku,kd_buku',
            'judul_buku'   => 'required|string|max:150',
            'penulis'      => 'required|string|max:100',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori'  => 'required|string|exists:kategori,kd_kategori',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku = Buku::create($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil ditambahkan',
            'data'    => $buku,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status'  => false,
                'message' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'judul_buku'   => 'required|string|max:150',
            'penulis'      => 'required|string|max:100',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori'  => 'required|string|exists:kategori,kd_kategori',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diubah',
            'data'    => $buku,
        ], 200);
    }

    public function destroy($id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status'  => false,
                'message' => 'Data buku tidak ditemukan',
            ], 404);
        }

        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil dihapus',
        ], 200);
    }
}