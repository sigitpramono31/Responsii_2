<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product; // Import model Product
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Mengambil semua produk beserta kategori untuk ditampilkan di Bootstrap
        $products = Product::with('category')->get();

        // Mengirim data ke view welcome.blade.php
        return view('welcome', compact('products'));
    }
}