<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerOrderTrackingController extends Controller
{
    public function index(Request $request): View
    {
        $order = null;
        $statusLabel = null;
        $statusColor = null;
        $error = null;
        $searchedNumber = trim($request->input('order_number', ''));

        if ($request->has('order_number') && !empty($searchedNumber)) {
            $order = Order::where('order_number', $searchedNumber)
                ->with(['customer', 'orderItems'])
                ->first();

            if ($order) {
                $statusMap = [
                    'pending' => ['label' => 'Menunggu Konfirmasi', 'color' => 'yellow'],
                    'confirmed' => ['label' => 'Pesanan Dikonfirmasi', 'color' => 'blue'],
                    'partially_fulfilled' => ['label' => 'Sebagian Barang Tersedia', 'color' => 'indigo'],
                    'completed' => ['label' => 'Pesanan Selesai', 'color' => 'green'],
                    'cancelled' => ['label' => 'Pesanan Dibatalkan', 'color' => 'red'],
                ];

                $currentStatus = $order->status;
                $statusLabel = $statusMap[$currentStatus]['label'] ?? ucfirst($currentStatus);
                $statusColor = $statusMap[$currentStatus]['color'] ?? 'gray';
            } else {
                $error = 'Pesanan tidak ditemukan.';
            }
        }

        return view('customer.orders.track', compact('order', 'searchedNumber', 'statusLabel', 'statusColor', 'error'));
    }
}
