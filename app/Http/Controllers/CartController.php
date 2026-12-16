<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukSepatu;

class CartController extends Controller
{
    public function add(Request $request, $slug)
    {
        $product = ProdukSepatu::with('merk')
            ->where('slug', $slug)
            ->firstOrFail();

        // Ambil pilihan warna dan ukuran dari database
        $colors = array_map('trim', explode(',', $product->warna));

        $sizeParts = array_map('trim', explode('-', $product->ukuran));
        $sizeStart = (int) ($sizeParts[0] ?? 38);
        $sizeEnd = (int) ($sizeParts[count($sizeParts) - 1] ?? $sizeStart);
        $availableSizes = range($sizeStart, $sizeEnd);

        // Validasi input
        $validated = $request->validate([
            'size' => ['required', 'integer', 'in:' . implode(',', $availableSizes)],
            'color' => ['required', 'in:' . implode(',', $colors)],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = (int) $validated['quantity'];

        if ($quantity > $product->stok) {
            return back()->withErrors([
                'quantity' => 'Jumlah pembelian melebihi stok tersedia.'
            ])->withInput();
        }

        // Ambil keranjang dari session
        $cart = session()->get('cart', []);

        // Identitas item berdasarkan produk, ukuran, dan warna
        $cartKey = $product->id_produk . '-' .
            $validated['size'] . '-' .
            $validated['color'];

        $existingQuantity = $cart[$cartKey]['quantity'] ?? 0;

        // Validasi total jumlah jika item sudah ada
        if (($existingQuantity + $quantity) > $product->stok) {
            return back()->withErrors([
                'quantity' => 'Total jumlah produk di keranjang melebihi stok tersedia.'
            ])->withInput();
        }

        // Simpan produk ke session
        $cart[$cartKey] = [
            'product_id' => $product->id_produk,
            'name' => $product->nama_sepatu,
            'brand' => $product->merk->nama_merk,
            'slug' => $product->slug,
            'image' => $product->gambar,
            'price' => $product->harga,
            'size' => $validated['size'],
            'color' => $validated['color'],
            'quantity' => $existingQuantity + $quantity,
        ];

        session()->put('cart', $cart);

        return back()->with(
            'success',
            $product->nama_sepatu . ' berhasil ditambahkan ke keranjang.'
        );
    }



    public function index()
    {
        $cart = session()->get('cart', []);

        $total = 0;
        $totalItems = 0;

        foreach ($cart as $key => $item) {

            $product = ProdukSepatu::find($item['product_id']);

            if (!$product) {
                $cart[$key]['available'] = false;
                $cart[$key]['available_stock'] = 0;
                $cart[$key]['stock_warning'] = 'Produk sudah tidak tersedia.';
            } else {
                $cart[$key]['available'] = true;
                $cart[$key]['available_stock'] = $product->stok;

                if ($item['quantity'] > $product->stok) {
                    $cart[$key]['stock_warning'] =
                        'Jumlah melebihi stok terbaru. Stok tersedia: ' . $product->stok;
                } else {
                    $cart[$key]['stock_warning'] = null;
                }

                $cart[$key]['price'] = $product->harga;
            }

            $cart[$key]['subtotal'] =
                $cart[$key]['price'] * $cart[$key]['quantity'];

            $total += $cart[$key]['subtotal'];
            $totalItems += $cart[$key]['quantity'];
        }

        session()->put('cart', $cart);

        return view('customer.cart', compact(
            'cart',
            'total',
            'totalItems'
        ));
    }





    public function update(Request $request, $key)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$key])) {
            return redirect()->route('cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = ProdukSepatu::find($cart[$key]['product_id']);

        if (!$product) {
            unset($cart[$key]);

            session()->put('cart', $cart);

            return redirect()->route('cart.index')
                ->with('error', 'Produk sudah tidak tersedia dan dihapus dari keranjang.');
        }

        $quantity = (int) $validated['quantity'];

        if ($quantity > $product->stok) {
            return redirect()->route('cart.index')
                ->with('error', 'Jumlah melebihi stok tersedia. Stok saat ini: ' . $product->stok);
        }

        $cart[$key]['quantity'] = $quantity;
        $cart[$key]['price'] = $product->harga;

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }


    public function remove($key)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$key])) {
            return redirect()->route('cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        unset($cart[$key]);

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }


}