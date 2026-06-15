@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex gap-2">
                <a href="{{ route('category.index') }}" class="btn btn-primary btn-lg">Category List</a>
                <a href="{{ route('products.index') }}" class="btn btn-success btn-lg">Product List</a>
            </div>
            <h3>Category List</h3>
            <a href="{{ route('category.create') }}" class="btn btn-primary">Add Category</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Is Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->dec }}</td>
                        <td>{{ $category->is_active == 1 ? 'Active' : 'In-Active' }}</td>
                        <td>
                            <a href=""data-bs-toggle="modal" data-bs-target="#showCustomer{{ $category->id }}"
                                class="btn btn-primary">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-warning"><i
                                    class="fa-solid fa-pen-to-square"></i></a>
                            <a href=""data-bs-toggle="modal" data-bs-target="#deleteCustomer{{ $category->id }}"
                                class="btn btn-danger">
                                <i class="fa-solid fa-trash"></i>
                            </a>

                            @include('categories.show')
                            @include('categories.delete')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
