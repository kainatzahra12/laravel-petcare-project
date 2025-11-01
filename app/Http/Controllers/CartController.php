<?php

namespace App\Http\Controllers;

use App\Models\Addtocart;
use App\Models\order_items;
use App\Models\orders;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // ✅ Show all items in cart
    public function index()
    {
        $cartItems = Addtocart::with('product')
            ->where('owner_id', Auth::id())
            ->get();

        return view('frontend.cart', compact('cartItems'));
    }

    // ✅ Add product to cart
   public function addToCart(Request $request, $id)
{
    $product = Product::findOrFail($id);
    $quantity = $request->input('quantity', 1);

    $existing = \App\Models\Addtocart::where('owner_id', Auth::id())
        ->where('product_id', $id)
        ->first();

    if ($existing) {
        $existing->quantity += $quantity;
        $existing->save();
    } else {
        Addtocart::create([
            'owner_id' => Auth::id(),
            'product_id' => $id,
            'quantity' => $quantity,
            'price' => $product->price,
        ]);
    }

    return back()->with('success', $product->name . ' added to cart!');
}

    // ✅ Remove from cart
    public function remove($id)
    {
        Addtocart::where('id', $id)->where('owner_id', Auth::id())->delete();
        return back()->with('success', 'Item removed from cart.');
    }


    public function checkout()
{
    $owner_id = Auth::id();
    $cartItems = Addtocart::where('owner_id', $owner_id)->get();

    if ($cartItems->isEmpty()) {
        return back()->with('error', 'Your cart is empty!');
    }

    // Total calculate
    $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);

    // ✅ Create order
    $order = orders::create([
        'owner_id' => $owner_id,
        'total_amount' => $total,
    ]);

    // ✅ Create order items
    foreach ($cartItems as $cart) {
        order_items::create([
            'order_id' => $order->id,
            'product_id' => $cart->product_id,
            'shelter_id' => $cart->product->shelter_id,
            'quantity' => $cart->quantity,
            'price' => $cart->price,
        ]);
    }

    // ✅ Clear cart after checkout
    Addtocart::where('owner_id', $owner_id)->delete();

    return redirect()->route('owner.orders')->with('success', 'Order placed successfully!');
}


public function myOrders()
{
    $orders = orders::with('items.product')
        ->where('owner_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('frontend.owner-orders', compact('orders'));
}
// ✅ Owner Cart Products
public function ownerCart()
{
    $cartItems = Addtocart::with('product')
        ->where('owner_id', Auth::id())
        ->get();

    $total = $cartItems->sum(function ($item) {
        return $item->product->price * $item->quantity;
    });

    return view('ownerdashboard.ownercart', compact('cartItems', 'total'));
}


// ✅ Owner My Orders
public function Orders()
{
    $orders = Orders::with('items.product')
        ->where('owner_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('ownerdashboard.ownerorders', compact('orders'));
}


}
