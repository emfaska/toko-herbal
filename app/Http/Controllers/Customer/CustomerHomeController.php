<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CustomerHomeController extends Controller
{
    public function index(): View
    {
        if (!Schema::hasTable('settings') || !Schema::hasColumn('orders', 'service_type')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        $categories = Category::where('is_active', true)->get();
        
        // Batasi 4 produk terbaru agar tampil tepat 1 baris pada layar desktop
        $featuredProducts = Product::where('is_active', true)
            ->with('category')
            ->latest()
            ->take(4)
            ->get();

        $storeInfo = Setting::getStoreInformation();
        $storeStatus = $storeInfo;
        $isOpen = $storeInfo['is_open'];
        $operationalHours = $storeInfo['schedule'];

        return view('customer.home', compact('categories', 'featuredProducts', 'isOpen', 'operationalHours', 'storeInfo', 'storeStatus'));
    }
}
