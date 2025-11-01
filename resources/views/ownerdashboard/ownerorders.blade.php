@extends('layouts.ownerpanel')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold text-primary">📦 My Orders</h3>
    <hr>

    @if($orders->isEmpty())
        <p class="text-muted">You haven’t placed any orders yet.</p>
    @else
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>
                            @foreach($order->items as $item)
                                <div>
                                    <img src="{{ asset('storage/' . $item->product->photo) }}" width="50" class="rounded me-2">
                                    {{ $item->product->name }} (x{{ $item->quantity }})
                                </div>
                            @endforeach
                        </td>
                        <td>${{ $order->total }}</td>
                        <td>
                            <span class="badge 
                                @if($order->status == 'Pending') bg-warning text-dark
                                @elseif($order->status == 'Approved') bg-info
                                @elseif($order->status == 'Delivered') bg-success
                                @else bg-danger
                                @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
