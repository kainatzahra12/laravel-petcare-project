@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <h2 class="fw-bold text-primary text-center mb-4">🛒 Manage Your Products</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <!-- Add Product Button -->
    <div class="text-center mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="fa-solid fa-plus-circle me-2"></i>Add New Product
        </button>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('shelter.products.store') }}" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-2" placeholder="Product Name" required>
                    <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
                    <input type="number" name="price" class="form-control mb-2" placeholder="Price" required>
                    <input type="number" name="stock" class="form-control mb-2" placeholder="Stock Quantity" required>
                    <input type="text" name="category" class="form-control mb-2" placeholder="Category">
                    <input type="file" name="photo" class="form-control mb-2" accept="image/*">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Product Cards -->
    <div class="row mt-4">
        @foreach($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 h-100">
                <img src="{{ asset('storage/' . $product->photo) }}" class="card-img-top" style="height:200px;object-fit:cover">
                <div class="card-body text-center">
                    <h5>{{ $product->name }}</h5>
                    <p>{{ $product->description ?? 'No details' }}</p>
                    <p><strong>Price:</strong> Rs {{ $product->price }}</p>
                    <p><strong>Stock:</strong> {{ $product->stock }}</p>
                    <p><strong>Category:</strong> {{ $product->category ?? 'N/A' }}</p>

                    <!-- Edit and Delete -->
                    <form action="{{ route('shelter.products.delete', $product->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm mt-2" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
