<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerCartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $totalQuantity = 0;
        $totalPrice = 0;

        foreach ($cart as $item) {
            $totalQuantity += (int) $item['quantity'];
            $totalPrice += ((float) $item['price']) * ((int) $item['quantity']);
        }

        return view('customer.cart.index', compact('cart', 'totalQuantity', 'totalPrice'));
    }

    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active) {
            return redirect()->back()->with('error', 'Produk tidak aktif.');
        }

        if ($product->stock <= 0) {
            return redirect()->back()->with('error', 'Stok produk habis.');
        }

        $cart = session()->get('cart', []);
        $currentQty = isset($cart[$product->id]) ? (int) $cart[$product->id]['quantity'] : 0;
        $addQty = (int) $request->quantity;
        $newQty = $currentQty + $addQty;

        if ($newQty > $product->stock) {
            return redirect()->back()->with('error', "Jumlah melebihi stok yang tersedia (Stok: {$product->stock}).");
        }

        $cart[$product->id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'quantity' => $newQty,
            'image' => $product->image,
            'stock' => (int) $product->stock,
            'slug' => $product->slug,
        ];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer'],
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $newQty = (int) $request->quantity;

        if ($newQty <= 0) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
        }

        if ($newQty > $product->stock) {
            return redirect()->back()->with('error', "Jumlah melebihi stok yang tersedia (Stok: {$product->stock}).");
        }

        $cart[$product->id]['quantity'] = $newQty;
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
