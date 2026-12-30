<?php

namespace App\Http\Controllers;

use App\Models\Mesin;
use Illuminate\Http\Request;

private array $rules = [
    'kode' => 'required|string|max:50',
    'jenis' => 'required|string|max:100',
    'merek' => 'required|string|max:100',
    'kapasitas' => 'required|numeric',
    'status' => 'required|string|max:50',
];

class MesinController extends Controller
{
    //Menampilkan daftar mesin
    public function index()
    {
        $daftar = Mesin::all();

    return view('mesin.index', compact('daftar'));
}

    //Tambah Data
    public function create()
    {
        $layanans = Layanan::orderBy('nama_paket')->get();
        return view('mesin.create', compact('layanans'));
    }

    //Menyimpan data baru
    public function store(Request $request)
    {
        $data = $request->validate($this->rules);
        mesin::create($data);

        return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil ditambahkan.');
    }

    //Edit Data
    public function edit($id)
    {
        $layanans = Layanan::orderBy('nama_deterjen')->get();
        $m = Mesin::findOrFail($id);
        return view('mesin.edit', compact('m'));
    }

    //Memperbarui data di database
    // public function update (Request $request, Mesin $mesin)
    public function update(Request $request, $id)
    {
        // $data = request ->validate($this->rules);
        $request->validate([
            'kode' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'merek' => 'required|string|max:100',
            'kapasitas' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);
        // $mesin = $request->validate($this->rules);
        $m = Mesin::findOrFail($id);
        $m->update($request->all());

        return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil diperbarui.');
    }

    //Menghapus data dari database
    public function destroy($id)
    {
        $m = Mesin::findOrFail($id);
        $m->delete();

        return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil dihapus.');
    }
}

// use App\Models\Mesin;
// use App\Models\Layanan;
// use Illuminate\Http\Request;
// private array $rules = [
// 'kode' => 'required|string|max:50',
// 'jenis' => 'required|string|max:100',
// 'merek' => 'required|string|max:100',
// 'kapasitas' => 'required|numeric',
// 'status' => 'required|string|max:50',
// 'layanan_id' => 'nullable|exists:layanans,id', // K1.3 validasi rujukan
// ];
// public function create()
// {
// $layanans = Layanan::orderBy('nama_paket')->get(); // cek nama kolom label
// return view('mesin.create', compact('layanans'));
// }
// public function store(Request $request)
// {
// $data = $request->validate($this->rules);
// Mesin::create($data);
// return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil
// ditambahkan!');
// }
// public function edit(Mesin $mesin)
// {
// $layanans = Layanan::orderBy('nama_paket')->get();
// return view('mesin.edit', compact('mesin', 'layanans'));
// }
// public function update(Request $request, Mesin $mesin)
// {
// $data = $request->validate($this->rules);
// $mesin->update($data);
// return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil
// diperbarui!');
// }