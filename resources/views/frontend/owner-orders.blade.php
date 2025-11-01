@extends('layouts.frontend')

@section('content')


<div class="container px-20 py-5">
    <h3 class="fw-bold mb-4 text-primary">My Orders</h3>

    @forelse($orders as $order)
        <div class="card mb-4 shadow-sm p-3">
            <div class="d-flex justify-content-between">
                <h5>Order #{{ $order->id }}</h5>
                <span class="badge 
        @if($order->status == 'Pending') bg-warning text-dark
        @elseif($order->status == 'Approved') bg-info
        @elseif($order->status == 'Delivered') bg-success
        @else bg-danger
        @endif">
        {{ $order->status }}
    </span>
            </div>
            <p class="mb-1">Total: <strong>${{ $order->total_amount }}</strong></p>
            <small class="text-muted">Placed on: {{ $order->created_at->format('d M, Y') }}</small>

            <ul class="mt-3">
                @foreach($order->items as $item)
                    <li>
                        {{ $item->product->name }} — 
                        Quantity: {{ $item->quantity }} × ${{ $item->price }}
                    </li>
                @endforeach
            </ul>
        </div>
    @empty
        <p class="text-muted text-center">You have not placed any orders yet.</p>
    @endforelse
</div>
@endsection
