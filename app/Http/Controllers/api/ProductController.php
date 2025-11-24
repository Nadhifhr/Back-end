<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function ShowAll()
    {
        $products = Product::all()->map(function ($p) {

            return [
                'id' => $p->id,
                'name' => $p->judul,               // React pakai "name"
                'category' => trim($p->kategori),  // Trim untuk buang spasi
                'price' => (int) $p->harga,
                'image' => $p->gambar
                    ? url('storage/' . $p->gambar)
                    : 'https://via.placeholder.com/150', // fallback biar muncul
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }
}
