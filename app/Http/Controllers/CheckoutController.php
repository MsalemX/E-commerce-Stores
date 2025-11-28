<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('client.stores.index')->with('error', 'السلة فارغة');
        }
        return view('client.checkout.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('client.stores.index')->with('error', 'السلة فارغة');
        }

        $total = array_reduce($cart, function ($sum, $item) {
            return $sum + $item['total'];
        }, 0);

        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'total' => $total,
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['total'],
            ]);
        }

        // clear cart
        session()->forget('cart');

        return redirect()->route('client.stores.index')->with('success', 'تمت عملية الشراء بنجاح');
    }
}
