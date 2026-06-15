@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <h3 class="my-4">Edit Product</h3>

                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category:</label>
                        <select name="category_id" class="form-select" id="category_id" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input name="name" type="text" class="form-control" id="name"
                            value="{{ $product->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image:</label>
                        <input name="image" type="file" class="form-control" id="image">
                        @if ($product->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    style="width: 100px;">
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Price:</label>
                        <input name="price" type="number" step="0.01" class="form-control" id="price"
                            value="{{ $product->price }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input name="stock" type="number" class="form-control" id="stock"
                            value="{{ $product->stock }}" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input name="is_active" type="checkbox" class="form-check-input" id="is_active" value="1"
                            {{ $product->is_active ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label">Is Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>
@endsection
