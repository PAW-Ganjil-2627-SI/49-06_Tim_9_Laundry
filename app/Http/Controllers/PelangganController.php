<?php

namespace App\Http\Controllers;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::orderBy('id', 'desc')->get();
        return view('pelanggan.index', compact('pelanggan'));
    }
    public function create()
    {
        $NamaBahan = NamaBahan::all();
        return view('pelanggan.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string',
            'nomor_telepon'  => 'required|string',
            'berat'          => 'required|numeric',
            'nama_bahan'     => 'required|string',
        ]);

        Pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')->with('success', 'Data berhasil ditambahkan');
    }
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $NamaBahan = NamaBahan::all();
        return view('pelanggan.edit', compact('pelanggan','NamaBahan'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string',
            'nomor_telepon'  => 'required|string',
            'berat'          => 'required|numeric',
            'nama_bahan'     => 'required|string',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($request->all());

        return redirect()->route('pelanggan.index')->with('success', 'Data berhasil diperbarui');
    }
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data berhasil dihapus');
    }
    public function deleteALL()
    {
        Pelanggan::truncate();

        return redirect()->route('pelanggan.index')->with('success', 'Semua data berhasil dihapus');
    }
}
