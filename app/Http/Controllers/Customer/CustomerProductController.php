<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::where('is_active', true)->with('category');

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $products = $query->latest()->paginate(12)->appends($request->query());
        $categories = Category::where('is_active', true)->get();

        return view('customer.products.index', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        if (!$product->is_active) {
            abort(404);
        }

        $product->load('category');

        return view('customer.products.show', compact('product'));
    }
}
