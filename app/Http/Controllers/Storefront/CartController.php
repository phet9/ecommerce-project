<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        return view('storefront.cart', [
            'cart' => $this->cart($request),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $qty = (int) ($data['quantity'] ?? 1);
        $cart = $this->cart($request);

        if (isset($cart['items'][$product->id])) {
            $cart['items'][$product->id]['quantity'] += $qty;
        } else {
            $cart['items'][$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => $qty,
                'image' => $product->image,
            ];
        }

        $this->recalculate($cart);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Added to cart.');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $cart = $this->cart($request);

        foreach ($data['quantities'] as $productId => $qty) {
            $qty = (int) $qty;
            if ($qty <= 0) {
                unset($cart['items'][$productId]);
                continue;
            }
            if (isset($cart['items'][$productId])) {
                $cart['items'][$productId]['quantity'] = $qty;
            }
        }

        $this->recalculate($cart);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $this->cart($request);
        unset($cart['items'][$product->id]);
        $this->recalculate($cart);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Item removed.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return back()->with('success', 'Cart cleared.');
    }

    private function cart(Request $request): array
    {
        return $request->session()->get('cart', [
            'items' => [],
            'total' => 0,
        ]);
    }

    private function recalculate(array &$cart): void
    {
        $total = 0;

        foreach ($cart['items'] as $key => $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $cart['items'][$key]['subtotal'] = $subtotal;
            $total += $subtotal;
        }

        $cart['total'] = $total;
    }
}
