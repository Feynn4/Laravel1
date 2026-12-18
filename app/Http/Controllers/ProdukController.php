<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Http\Resources\ProdukResource;
use App\Http\Resources\ProdukCollection;
use App\Http\Requests\StoreProdukRequest;
use App\Http\Requests\UpdateProdukRequest;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->paginate(10);

        return new ProdukCollection($produk);
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->find($id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return new ProdukResource($produk);
    }

    public function store(StoreProdukRequest $request)
    {
        $produk = Produk::create($request->validated());
        $produk->load('kategori');

        $resource = new ProdukResource($produk);

        return $resource->response()->setStatusCode(201);
    }

    public function update(UpdateProdukRequest $request, $id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->update($request->validated());
        $produk->load('kategori');

        return new ProdukResource($produk);
    }

    public function destroy($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->delete();

        return response()->json([
            'message' => "Produk {$id} berhasil dihapus"
        ], 200);
    }
}