<?php

namespace App\Http\Controllers;

use App\Models\Addtocart;
use App\Models\order_items;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShelterProductController extends Controller
{
    public function index()
    {
        $products = Product::where('shelter_id', Auth::id())->get();
        return view('admin.products', compact('products'));
    }

    public function website()
{
    $products = Product::with('shelter')->get();
    return view('index', compact('products'));
}

// public function addToCart($id)
// {
//     $product = Product::findOrFail($id);

//     Addtocart::updateOrCreate(
//         ['owner_id' => Auth::id(), 'product_id' => $id],
//         ['quantity' => \DB::raw('quantity + 1')]
//     );

//     return back()->with('success', 'Product added to your cart!');
// }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->all();
        $data['shelter_id'] = Auth::id();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        Product::create($data);

        return back()->with('success', 'Product added successfully!');
    }
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->shelter_id != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        $product->update($data);

        return back()->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->shelter_id != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully!');
    }

    public function receivedOrders()
{
    $shelterId = Auth::id();

    // Get orders jisme shelter ke products hain
    $orders = \App\Models\Orders::whereHas('items.product', function ($query) use ($shelterId) {
        $query->where('shelter_id', $shelterId);
    })
    ->with(['items.product', 'items.order'])
    ->orderBy('created_at', 'desc')
    ->get();

    return view('admin.shelter-order', compact('orders'));
}



public function updateOrderStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|string|in:Pending,Approved,Rejected,Delivered'
    ]);

    $order = \App\Models\orders::findOrFail($id);
    $order->status = $request->status;
    $order->save();

    return back()->with('success', 'Order status updated successfully!');
}



}

