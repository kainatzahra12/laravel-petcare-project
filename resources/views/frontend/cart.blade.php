@extends('layouts.frontend')

@section('content')
<div class="container mt-5">
  <h2 class="text-center mb-4">🛒 Your Cart</h2>

  @if($cartItems->isEmpty())
      <p class="text-center text-muted">Your cart is empty.</p>
  @else
  <table class="table table-bordered">
      <thead>
          <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Action</th>
          </tr>
      </thead>
      <tbody>
          @foreach($cartItems as $item)
          <tr>
              <td>{{ $item->product->name }}</td>
              <td>${{ $item->product->price }}</td>
              <td>{{ $item->quantity }}</td>
              <td>
                  <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm">Remove</button>
                  </form>
              </td>
          </tr>
          @endforeach
      </tbody>
  </table>
  @endif
</div>
@endsection
