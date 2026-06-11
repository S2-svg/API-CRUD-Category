@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Welcome to API CRUD Laravel</h1>
            <p class="col-md-8 fs-4">This is a Laravel project with Category CRUD functionality.</p>
            <a href="{{ route('category.index') }}" class="btn btn-primary btn-lg">Go to Category List</a>
        </div>
    </div>
</div>
@endsection
