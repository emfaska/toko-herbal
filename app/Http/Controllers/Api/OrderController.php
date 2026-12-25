<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $orders = Order::with(['customer', 'orderItems.product'])->latest()->paginate(15);

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $order = DB::transaction(function () use ($validated) {
            $today = date('Ymd');
            $count = Order::whereDate('created_at', now()->toDateString())->count() + 1;
            $orderNumber = 'TH-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            while (Order::where('order_number', $orderNumber)->exists()) {
                $count++;
                $orderNumber = 'TH-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }

            $order = Order::create([
                'customer_id' => $validated['customer_id'] ?? null,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'service_type' => $validated['service_type'] ?? 'pickup',
                'total_amount' => 0,
                'notes' => $validated['notes'] ?? null,
                'ordered_at' => $validated['ordered_at'] ?? now(),
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $itemData) {
                // Strictly fetch price from Database Product
                $product = Product::findOrFail($itemData['product_id']);
                $price = (float) $product->price;
                $quantity = (int) $itemData['quantity'];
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

        $order->load(['customer', 'orderItems.product']);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Order $order): OrderResource
    {
        $order->load(['customer', 'orderItems.product']);

        return new OrderResource($order);
    }

    public function receipt(Order $order): JsonResponse
    {
        $order->load(['customer', 'orderItems']);

        // Calculate total_amount strictly from items where is_available = true
        $calculatedTotal = $order->orderItems
            ->where('is_available', true)
            ->sum(fn($item) => (float) $item->subtotal);

        $items = $order->orderItems->map(function ($item) {
            return [
                'name'         => $item->product_name,
                'price'        => (float) $item->price,
                'quantity'     => (int) $item->quantity,
                'subtotal'     => (float) $item->subtotal,
                'is_available' => (bool) ($item->is_available ?? true),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data'    => [
                'order_number' => $order->order_number,
                'ordered_at'   => ($order->ordered_at ?? $order->created_at)?->toIso8601String(),
                'status'       => $order->status,
                'service_type' => $order->service_type ?? 'pickup',
                'customer'     => [
                    'name'    => $order->customer?->name ?? 'Pelanggan Umum',
                    'phone'   => $order->customer?->phone,
                    'address' => $order->customer?->address,
                    'email'   => $order->customer?->email,
                ],
                'items'        => $items,
                'total_amount' => (float) $calculatedTotal,
            ],
        ], 200);
    }

    public function lookup(string $orderNumber): OrderResource
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['customer', 'orderItems.product'])
            ->firstOrFail();

        return new OrderResource($order);
    }

    public function update(UpdateOrderRequest $request, Order $order): OrderResource
    {
        $validated = $request->validated();

        // FASE 3B: Fulfillment per-item
        if (isset($validated['items']) && is_array($validated['items'])) {
            // ── Security: Verify all order_item_ids belong to this order ──────────
            $submittedItemIds = array_column($validated['items'], 'order_item_id');
            $validItemIds = $order->orderItems()->pluck('id')->toArray();
            $invalidItemIds = array_diff($submittedItemIds, $validItemIds);

            if (!empty($invalidItemIds)) {
                abort(422, 'Beberapa item tidak ditemukan dalam pesanan ini.');
            }

            // ── Security: Detect duplicate order_item_id in payload ───────────────
            if (count($submittedItemIds) !== count(array_unique($submittedItemIds))) {
                abort(422, 'Terdapat duplikat order_item_id dalam data yang dikirim.');
            }

            DB::transaction(function () use ($validated, $order) {
                foreach ($validated['items'] as $itemData) {
                    $order->orderItems()
                        ->where('id', $itemData['order_item_id'])
                        ->update(['is_available' => (bool) $itemData['is_available']]);
                }

                // Muat ulang items setelah update
                $order->load('orderItems');

                // Hitung ulang total hanya dari item yang tersedia
                $newTotal = $order->orderItems->sum(function ($item) {
                    return $item->is_available ? (float) $item->subtotal : 0;
                });

                // Tentukan status otomatis berdasarkan ketersediaan item
                $availableCount   = $order->orderItems->where('is_available', true)->count();
                $totalCount       = $order->orderItems->count();

                if ($availableCount === $totalCount) {
                    $newStatus = 'confirmed';
                } elseif ($availableCount > 0) {
                    $newStatus = 'partially_fulfilled';
                } else {
                    $newStatus = 'cancelled';
                }

                $order->update([
                    'total_amount' => $newTotal,
                    'status'       => $newStatus,
                ]);
            });
        } else {
            // Backward-compatible: update status/notes/customer_id saja
            $allowedFields = array_filter(
                $validated,
                fn($key) => in_array($key, ['status', 'notes', 'customer_id']),
                ARRAY_FILTER_USE_KEY
            );
            if (!empty($allowedFields)) {
                $order->update($allowedFields);
            }
        }

        $order->load(['customer', 'orderItems.product']);

        return new OrderResource($order);
    }

    public function destroy(Order $order): JsonResponse
    {
        $order->delete();

        return response()->json([
            'message' => 'Order deleted successfully',
        ], 200);
    }
}
