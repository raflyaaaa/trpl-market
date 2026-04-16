<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Product::orderBy('name', 'asc')->get();
        return response()->json([
            'status' => true,
            'message' => 'Data Ditemukan',
            'data' => $data,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        $data = new Product(); // memulai instance model Product
        $rules = [ // aturan validasi untuk data yang diterima
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules); // gunakan class validator dari Support Facades Validator
        if ($validator->fails()) { // pengecekan validasi yang diterima
            return response()->json([ // jika validasi berikan response json
                'status' => false,
                'message' => 'gagal input data',
                'data' => $validator->errors(),
            ], 401);
        }
        $data->name = $request->name; // mengisi nama produk
        $data->price = $request->price; // mengisi harga produk
        $data->description = $request->description; // mengisi deskripsi produk
        $data->stock = $request->stock; // mengisi stok produk
        $data->save(); // menyimpan data produk ke database

        return response()->json([ // jika berhasil berikan response json
            'status' => true,
            'message' => 'berhasil input data',
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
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
