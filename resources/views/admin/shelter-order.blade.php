@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <h3 class="fw-bold text-primary mb-4">📦 Received Orders</h3>

    @if($orders->isEmpty())
        <p class="text-muted text-center">No orders received yet.</p>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Owner</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @foreach($order->items as $item)
                        @if($item->product && $item->product->shelter_id == Auth::id())
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->owner->name ?? 'Unknown' }}</td>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>
    <form action="{{ route('shelter.orders.updateStatus', $order->id) }}" method="POST">
        @csrf
        @method('PUT')
        <select name="status" class="form-select form-select-sm d-inline w-auto">
            <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Approved" {{ $order->status == 'Approved' ? 'selected' : '' }}>Approved</option>
            <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="Rejected" {{ $order->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        <button class="btn btn-sm btn-primary mt-1">Update</button>
    </form>
</td>

                            </tr>
                        @endif
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
