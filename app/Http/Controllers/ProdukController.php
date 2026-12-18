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
    /**
     * Menampilkan daftar produk dari database dengan pagination.
     */
    public function index()
    {
        $produk = Produk::paginate(10);

        return new ProdukCollection($produk);
    }

    /**
     * Menampilkan detail satu produk.
     */
    public function show($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        return new ProdukResource($produk);
    }

    /**
     * Menyimpan produk baru dengan validasi FormRequest.
     */
    public function store(StoreProdukRequest $request)
    {
        $produk = Produk::create($request->validated());

        $resource = new ProdukResource($produk);

        return $resource->response()->setStatusCode(201);
    }

    /**
     * Memperbarui data produk (mendukung PUT maupun PATCH via FormRequest).
     */
    public function update(UpdateProdukRequest $request, $id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->update($request->validated());

        return new ProdukResource($produk);
    }

    /**
     * Menghapus produk menggunakan Soft Delete.
     */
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