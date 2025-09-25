<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Catch_;

class ProductController extends Controller
{
    /**
     * tampilkan semua data Produk.
     * Beserta pemiliknya (user)
     */
    public function index()
    {
    }
    /**
     * cari produk berdasarkan 'name'
     * dan ikutkan relasinya
     */
    public function search(Request $req)
    {
        
        try {
            // validasi minimal 3 huruf untuk pencarian
            $validated = $req->validate([
                'teks' => 'required|min:3',
            ],[
                // pesan error custom
                'teks.required' => ':Atribute jangan dikosongkan lah!',
                'teks.min' => 'Ini: Atribute kurang  dari :min bos!',
            ],[
                // custom atributtes
                'teks'=> 'huruf'
            ]);

            // proses pencarian produk berdasarkan teks yang dikirim
            $products = Product::query()
            ->where('name', 'like', '%'.$req->teks.'%') 
        ->with('user')                    
        ->get();                                      
        
        // return hasil pencarian 
        return response()->json([
            'pesan'=> 'Sukses!',
            'data'=> $products,
        ]);
    }
        // use illuminate\Validation\ValidationException;
        catch(ValidationException $ex) {
            return response()->json([
                'pesan' => 'Gagal!',
                'data' => $ex->getMessage(),
            ]);
            
        }
    }
        
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
