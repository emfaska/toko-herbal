<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerCheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $cartItems = [];
        $totalPrice = 0;
        $totalQuantity = 0;
        $warnings = [];

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);

            if (!$product || !$product->is_active) {
                $warnings[] = "Produk '{$item['name']}' sudah tidak aktif. Silakan hapus dari keranjang.";
                continue;
            }

            $price = (float) $product->price;
            $quantity = (int) $item['quantity'];
            $subtotal = $price * $quantity;

            $cartItems[] = [
                'product' => $product,
                'name' => $product->name,
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'stock' => $product->stock,
            ];

            $totalQuantity += $quantity;
            $totalPrice += $subtotal;
        }

        if (!empty($warnings)) {
            session()->flash('error', implode(' ', $warnings));
        }

        return view('customer.checkout.index', compact('cartItems', 'totalPrice', 'totalQuantity'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $serviceType = $request->input('service_type', 'pickup');

        $request->validate([
            'service_type' => ['required', 'string', 'in:pickup,delivery'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => [$serviceType === 'delivery' ? 'required' : 'nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ], [
            'service_type.required' => 'Silakan pilih jenis layanan (Pesan & Ambil di Toko atau Pesan Antar).',
            'address.required' => 'Alamat pengantaran wajib diisi untuk layanan Pesan Antar.',
        ]);

        // Validate products and stock before creating order
        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);

            if (!$product || !$product->is_active) {
                return redirect()->route('customer.cart.index')->with('error', "Produk '{$item['name']}' sudah tidak aktif.");
            }

            if ($product->stock <= 0) {
                return redirect()->route('customer.cart.index')->with('error', "Stok produk '{$product->name}' habis.");
            }

            if ((int) $item['quantity'] > $product->stock) {
                return redirect()->route('customer.cart.index')->with('error', "Stok produk '{$product->name}' hanya tersisa {$product->stock}.");
            }
        }

        // Prevent duplicate fast submissions
        $lockKey = 'checkout_lock_' . md5($request->phone . json_encode(array_keys($cart)));
        if (session()->has($lockKey) && session()->get($lockKey) > (time() - 5)) {
            $recentOrder = Order::whereDate('created_at', now()->toDateString())->latest()->first();
            if ($recentOrder) {
                session()->forget('cart');
                return redirect()->route('customer.order.success', $recentOrder->order_number);
            }
        }
        session()->put($lockKey, time());

        $order = DB::transaction(function () use ($request, $cart, $serviceType) {
            $customerAddress = $request->filled('address') 
                ? $request->address 
                : ($serviceType === 'pickup' ? 'Ambil di Toko Agency Herbal' : '-');

            $customer = Customer::where('phone', $request->phone)->first();

            if ($customer) {
                $customer->update([
                    'name' => $request->name,
                    'email' => $request->email ?? $customer->email,
                    'address' => $customerAddress,
                    'notes' => $request->notes ?? $customer->notes,
                ]);
            } else {
                $customer = Customer::create([
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'address' => $customerAddress,
                    'notes' => $request->notes,
                ]);
            }

            $today = date('Ymd');
            $count = Order::whereDate('created_at', now()->toDateString())->count() + 1;
            $orderNumber = 'TH-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            while (Order::where('order_number', $orderNumber)->exists()) {
                $count++;
                $orderNumber = 'TH-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }

            $order = Order::create([
                'customer_id' => $customer->id,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'service_type' => $serviceType,
                'total_amount' => 0,
                'notes' => $request->notes,
                'ordered_at' => now(),
            ]);

            $totalAmount = 0;

            foreach ($cart as $item) {
                $product = Product::findOrFail($item['product_id']);
                $price = (float) $product->price;
                $quantity = (int) $item['quantity'];
                $subtotal = $price * $quantity;

                $order->orderItems()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);

                $totalAmount += $subtotal;
            }

            $order->update(['total_amount' => $totalAmount]);

            return $order;
        });

        // Clear cart session on success
        session()->forget('cart');

        return redirect()->route('customer.order.success', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function success(string $order_number): View
    {
        $order = Order::where('order_number', $order_number)
            ->with(['customer', 'orderItems'])
            ->firstOrFail();

        return view('customer.orders.success', compact('order'));
    }
}
