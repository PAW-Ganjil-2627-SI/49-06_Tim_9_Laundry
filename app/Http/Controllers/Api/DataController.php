<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Http\Resources\PelangganResource;
use Illuminate\Http\Request;

class DataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return PelangganResource::collection(Pelanggan::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $validated = $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'nomor_telepon'  => 'required|max:20',
            'berat'          => 'required|numeric',
        ]);

        return new PelangganResource(Pelanggan::create($validated));
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $data)
    {
       return new PelangganResource($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelanggan $data)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'nomor_telepon'  => 'required|max:20',
            'berat'          => 'required|numeric',
        ]);

        $data->update($validated);
        return new PelangganResource($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $data)
    {

       $data->delete();
        return response()->noContent();
    }
}
