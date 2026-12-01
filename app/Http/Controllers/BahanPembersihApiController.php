<?php

namespace App\Http\Controllers;

use App\Models\BahanPembersih;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BahanPembersihApiController extends Controller
{
    private $rules = [
        'nama_bahan' => 'required|string|max:255',
        'kategori' => 'required|string|max:255',
        'merek' => 'required|string|max:255',
        'stok' => 'required|integer|min:0',
        'satuan' => 'required|string|max:255',
        'nama_supplier' => 'required|string|max:255',
    ];

    public function index()
    {
        return response()->json([
            'data' => BahanPembersih::orderBy('id', 'desc')->get(),
        ]);
    }

    public function show($id)
    {
        $bahan = BahanPembersih::find($id);

        if (!$bahan) {
            return response()->json(['message' => 'Data bahan tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $bahan]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data yang dikirim tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $bahan = BahanPembersih::create($validator->validated());

        return response()->json([
            'message' => 'Data bahan berhasil ditambahkan.',
            'data' => $bahan,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $bahan = BahanPembersih::find($id);

        if (!$bahan) {
            return response()->json(['message' => 'Data bahan tidak ditemukan.'], 404);
        }

        $rules = $this->rules;
        if ($request->isMethod('patch')) {
            foreach ($rules as $field => $rule) {
                $rules[$field] = 'sometimes|' . $rule;
            }
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data yang dikirim tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $bahan->update($validator->validated());

        return response()->json([
            'message' => 'Data bahan berhasil diperbarui.',
            'data' => $bahan->fresh(),
        ]);
    }

    public function destroy($id)
    {
        $bahan = BahanPembersih::find($id);

        if (!$bahan) {
            return response()->json(['message' => 'Data bahan tidak ditemukan.'], 404);
        }

        $bahan->delete();

        return response()->json(['message' => 'Data bahan berhasil dihapus.']);
    }
}
