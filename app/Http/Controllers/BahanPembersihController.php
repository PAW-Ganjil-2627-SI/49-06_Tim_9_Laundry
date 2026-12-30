<?php

namespace App\Http\Controllers;

use App\Models\BahanPembersih;
use App\Models\Mesin;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BahanPembersihController extends Controller
{
    // TAMPILKAN DATA
    public function index()
    {
        // Mengambil daftar mesin untuk dropdown
        $daftarMesin = Mesin::orderBy('kode')->get();

        // Mengambil data bahan beserta relasi mesin
        // Data tanpa mesin ditampilkan paling atas
        $list_bahan = BahanPembersih::with('mesin')
            ->orderByRaw('mesin_id IS NOT NULL')
            ->orderBy('id', 'desc')
            ->get();

        return view('bahan.index', compact(
            'list_bahan',
            'daftarMesin'
        ));
    }

    // VALIDASI DATA
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_bahan' => [
                'required',
                'string',
                'max:255'
            ],
            'kategori' => [
                'required',
                'string',
                'max:255'
            ],
            'merek' => [
                'required',
                'string',
                'max:255'
            ],
            'stok' => [
                'required',
                'integer',
                'min:0'
            ],
            'satuan' => [
                'required',
                'string',
                'max:100'
            ],
            'nama_supplier' => [
                'required',
                'string',
                'max:255'
            ],
            'mesin_id' => [
                'nullable',
                'integer',
                Rule::exists('mesin', 'id')
            ],
        ]);
    }

    // TAMBAH DATA
    public function store(Request $request)
    {
        BahanPembersih::create(
            $this->validatedData($request)
        );

        return redirect()->route('bahan.index')
            ->with(
                'success',
                'Data bahan pembersih berhasil ditambahkan.'
            );
    }

    // FORM EDIT
    public function edit($id)
    {
        $edit_data = BahanPembersih::findOrFail($id);

        $daftarMesin = Mesin::orderBy('kode')->get();

        $list_bahan = BahanPembersih::with('mesin')
            ->orderByRaw('mesin_id IS NOT NULL')
            ->orderBy('id', 'desc')
            ->get();

        return view('bahan.index', compact(
            'list_bahan',
            'edit_data',
            'daftarMesin'
        ));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $bahan = BahanPembersih::findOrFail($id);

        $bahan->update(
            $this->validatedData($request)
        );

        return redirect()->route('bahan.index')
            ->with(
                'success',
                'Data bahan pembersih berhasil diperbarui.'
            );
    }

    // HAPUS DATA
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()
                ->with(
                    'error',
                    'Maaf, Petugas tidak boleh menghapus data!'
                );
        }

        BahanPembersih::destroy($id);

        return redirect()->route('bahan.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
