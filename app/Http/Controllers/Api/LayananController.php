<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LayananResource;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // Menampilkan semua data layanan
    public function index()
    {
        return LayananResource::collection(Layanan::all());
    }

    // Menambahkan data layanan
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_paket' => 'required|string',
            'jenis' => 'required|string',
            'harga' => 'required|integer',
            'estimasi' => 'required|string',
            'deskripsi' => 'nullable|string',
        ]);

        return new LayananResource(Layanan::create($data));
    }

    // Menampilkan satu data layanan
    public function show(Layanan $layanan)
    {
        return new LayananResource($layanan);
    }

    // Mengubah data layanan
    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'nama_paket' => 'required|string',
            'jenis' => 'required|string',
            'harga' => 'required|integer',
            'estimasi' => 'required|string',
            'deskripsi' => 'nullable|string',
        ]);

        $layanan->update($data);

        return new LayananResource($layanan);
    }

    // Menghapus data layanan
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return response()->noContent();
    }
}
