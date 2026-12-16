<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukSepatu;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = ProdukSepatu::with('merk');

        // Pencarian produk
        if ($request->filled('search')) {
            $query->where('nama_sepatu', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan merek
        if ($request->filled('brand')) {
            $query->whereHas('merk', function ($q) use ($request) {
                $q->where('nama_merk', $request->brand);
            });
        }

        // Pengurutan produk
        if ($request->sort == 'price_low') {
            $query->orderBy('harga', 'asc');
        } elseif ($request->sort == 'price_high') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->orderBy('id_produk', 'desc');
        }

        $products = $query->get();

        return view('customer.catalog', compact('products'));
    }

    public function show($slug)
    {
        $product = ProdukSepatu::with('merk')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('customer.detail', compact('product'));
    }
}
