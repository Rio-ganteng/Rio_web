<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Daftar produk
    private function products()
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'Kaos Premium',
                'price' => 85000,
                'image' => 'kaos.jpg',
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL']
            ],
            2 => [
                'id' => 2,
                'name' => 'Celana Jeans',
                'price' => 150000,
                'image' => 'jeans.jpg',
                'sizes' => ['28', '29', '30', '31', '32']
            ],
            3 => [
                'id' => 3,
                'name' => 'Sepatu Sneakers',
                'price' => 250000,
                'image' => 'sepatu.jpg',
                'sizes' => ['39', '40', '41', '42', '43']
            ],
            4 => [
                'id' => 4,
                'name' => 'Tas Fashion',
                'price' => 175000,
                'image' => 'tas.jpg',
                'sizes' => ['One Size']
            ],
            5 => [
                'id' => 5,
                'name' => 'Hoodie Casual',
                'category' => 'Outerwear',
                'price' => 185000,
                'image' => 'hoodie.jpg',
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL']
            ],
            6 => [
                'id' => 6,
                'name' => 'Jaket Streetwear',
                'category' => 'Outerwear',
                'price' => 220000,
                'image' => 'jaket.jpg',
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL']
            ],
            7 => [
                'id' => 7,
                'name' => 'Kemeja Minimalis',
                'category' => 'Shirt',
                'price' => 135000,
                'image' => 'kemeja.jpg',
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL']
            ],
            8 => [
                'id' => 8,
                'name' => 'Sneakers Classic',
                'category' => 'Footwear',
                'price' => 275000,
                'image' => 'sneakers.jpg',
                'sizes' => ['39', '40', '41', '42', '43']
            ],
        ];
    }

    // Menambahkan produk ke keranjang
    public function add(Request $request, $id)
    {
        $products = $this->products();

        if (!isset($products[$id])) {
            abort(404);
        }

        $request->validate([
            'size' => ['required', 'string']
        ]);

        $product = $products[$id];

        if (!in_array($request->size, $product['sizes'], true)) {
            abort(422, 'Ukuran produk tidak tersedia.');
        }

        $size = $request->size;

        // Identitas produk berdasarkan ID dan ukuran
        $key = $id . '_' . $size;

        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['quantity']++;
        } else {
            $cart[$key] = $product;
            $cart[$key]['size'] = $size;
            $cart[$key]['quantity'] = 1;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk dan ukuran berhasil ditambahkan!');
    }

    // Menampilkan keranjang
    public function index()
    {
        $cart = session()->get('cart', []);

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart', compact('cart', 'total'));
    }

    // Mengubah jumlah produk
    public function update(Request $request, $key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $quantity = max(1, (int) $request->quantity);

            $cart[$key]['quantity'] = $quantity;

            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index');
    }

    // Menghapus produk
    public function remove($key)
    {
        $cart = session()->get('cart', []);

        unset($cart[$key]);

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }
}
