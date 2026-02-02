<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $cart = $this->cart($request);

        if (count($cart['items']) === 0) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty.');
        }

        return view('storefront.checkout', [
            'cart' => $cart,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = $this->cart($request);

        if (count($cart['items']) === 0) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'shipping_address' => ['required', 'string', 'max:255'],
        ]);

        $order = DB::transaction(function () use ($cart, $data) {
            foreach ($cart['items'] as $item) {
                $product = Product::find($item['product_id']);
                if (!$product || !$product->is_active || $product->stock < $item['quantity']) {
                    return null;
                }
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'shipping_address' => $data['shipping_address'],
                'total' => $cart['total'],
                'status' => 'pending',
            ]);

            foreach ($cart['items'] as $item) {
                $product = Product::find($item['product_id']);
                if (!$product) {
                    continue;
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        if (!$order) {
            return back()->with('error', 'Some items are out of stock.')->withInput();
        }

        $request->session()->forget('cart');

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order): View
    {
        return view('storefront.checkout-success', [
            'order' => $order->load('items'),
        ]);
    }

    private function cart(Request $request): array
    {
        return $request->session()->get('cart', [
            'items' => [],
            'total' => 0,
        ]);
    }
}
