@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex gap-2">
                <a href="{{ route('category.index') }}" class="btn btn-primary btn-lg">Category List</a>
                <a href="{{ route('products.index') }}" class="btn btn-success btn-lg">Product List</a>
            </div>
            <h3>Product List</h3>
            <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Is Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                No Image
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->is_active ? 'Active' : 'In-Active' }}</td>
                        <td>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#showProduct{{ $product->id }}"
                                class="btn btn-primary">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#deleteProduct{{ $product->id }}"
                                class="btn btn-danger">
                                <i class="fa-solid fa-trash"></i>
                            </a>

                            @include('products.show', ['product' => $product])
                            @include('products.delete', ['product' => $product])
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
