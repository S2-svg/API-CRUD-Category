@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Welcome to API CRUD Laravel</h1>
            <div class="d-flex gap-2">
                <a href="{{ route('category.index') }}" class="btn btn-primary btn-lg">Go to Category List</a>
                <a href="{{ route('products.index') }}" class="btn btn-success btn-lg">Go to Product List</a>
            </div>
        </div>
    </div>
</div>
@endsection
