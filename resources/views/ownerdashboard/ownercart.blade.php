@extends('layouts.ownerpanel')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold text-primary">🛒 My Cart</h3>
    <hr>

    @if($cartItems->isEmpty())
        <p class="text-muted">Your cart is empty.</p>
    @else
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cartItems as $item)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/' . $item->product->photo) }}" width="60" class="rounded">
                            {{ $item->product->name }}
                        </td>
                        <td>${{ $item->product->price }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ $item->product->price * $item->quantity }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <h5>Total: <strong>${{ number_format($total, 2) }}</strong></h5>
            <a href="#" class="btn btn-success mt-2">Proceed to Checkout</a>
        </div>
    @endif
</div>
@endsection
