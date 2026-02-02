<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->query('category');

        $products = Product::query()
            ->where('is_active', true)
            ->when($categorySlug, function ($query, $categorySlug) {
                $query->whereHas('category', function ($categoryQuery) use ($categorySlug) {
                    $categoryQuery->where('slug', $categorySlug);
                });
            })
            ->latest()
            ->get();

        return view('storefront.shop', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'activeCategory' => $categorySlug,
        ]);
    }

    public function show(Product $product): View
    {
        $product->load('category');

        return view('storefront.product', [
            'product' => $product,
        ]);
    }
}
