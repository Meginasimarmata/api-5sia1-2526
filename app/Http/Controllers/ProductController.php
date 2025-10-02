<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * Tampilkan semua data Produk beserta user pemiliknya
     */
    public function index()
    {
        $products = Product::query()
            ->where('is_available', true)
            ->with('user')
            ->get();

        return response()->json([
            'status' => 'Sukses',
            'data'   => $products
        ]);
    }

    /**
     * Cari produk berdasarkan `name`
     */
    public function search(Request $req)
    {
        try {
            $validated = $req->validate([
                'name' => 'required|min:3',
            ], [
                'name.required' => ':Attribute jangan dikosongkan lah!',
                'name.min'      => 'Ini :attribute kurang dari :min bos!',
            ], [
                'name'  => 'huruf'
            ]);

            $products = Product::query()
                ->where('name', 'like', '%'.$req->name.'%')
                ->with('user')
                ->get();

            return response()->json([
                'pesan' => 'Sukses!',
                'data'  => $products,
            ]);
        } catch (ValidationException $ex) {
            return response()->json([
                'pesan' => 'Gagal!',
                'data'  => $ex->getMessage(),
            ]);
        }
    }

    /**
     * Tampilkan form untuk membuat produk baru
     * (kalau API biasanya tidak dipakai, tapi kita buat dummy response)
     */
   

    /**
     * Simpan produk baru
     */
     public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'image_path' => 'nullable|string|max:255',
                'is_available' => 'boolean',
            ], [
                'user_id.required' => 'User ID wajib diisi!',
                'user_id.exists' => 'User tidak ditemukan!',
                'name.required' => 'Nama product wajib diisi!',
                'price.required' => 'Harga product wajib diisi!',
                'price.numeric' => 'Harga harus berupa angka!',
                'stock.required' => 'Stok product wajib diisi!',
                'stock.integer' => 'Stok harus berupa angka bulat!',
            ]);

            $validated['is_available'] = $request->is_available ?? true;

            $product = Product::create($validated);

            return response()->json([
                'status' => 'Sukses',
                'message' => 'Product berhasil ditambahkan!',
                'data' => $product->load('user')
            ]);

        } catch (ValidationException $ex) {
            return response()->json([
                'status' => 'Gagal',
                'errors' => $ex->errors(),
            ]);
        }
    }

    /**
     * Tampilkan detail product berdasarkan ID.
     * ID dikirim via query parameter: ?id=1
     */
   
    /**
     * Update data product yang sudah ada.
     * ID dikirim via query parameter: ?id=1
     */
   

    /**
     * Tampilkan detail produk berdasarkan ID (dikirim lewat query param).
     */
       public function show(Request $request)
    {
        $product = Product::find($request->id);

        if (!$product) {
            return response()->json([
                'status'  => 'Gagal',
                'message' => 'Produk tidak ditemukan!'
            ]);
        }

        return response()->json([
            'status' => 'Berhasil',
            'produk' => $product->load('user')
        ]);
    }

    /**
     * Perbarui data produk yang sudah ada (ID dari query param).
     */
    public function edit(Product $product)
    {
        return response()->json([
            'pesan' => 'Form edit produk (biasanya untuk web view, bukan API)',
            'data'  => $product,
        ]);
    }

    /**
     * Update produk
     */
   public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Produk tidak ditemukan!'
        ], 404);
    }

    $product->update([
        'user_id'     => $request->user_id,
        'name'        => $request->name,
        'price'       => $request->price,
        'stock'       => $request->stock,
        'is_available'=> $request->is_available ?? true, // default true
    ]);

    return response()->json([
        'status'  => 'Sukses',
        'message' => 'Product berhasil diupdate!',
        'data'    => $product
    ]);


}

     public function destroy(Request $request)
    {
        $product = Product::find($request->id);

        if (!$product) {
            return response()->json([
                'status' => 'Gagal',
                'message' => 'Product tidak ditemukan!'
            ]);
        }

        $product->delete();

        return response()->json([
            'status' => 'Sukses',
            'message' => 'Product berhasil dihapus!'
        ]);
    }
}
 