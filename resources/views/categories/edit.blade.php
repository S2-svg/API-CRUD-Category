@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <h3 class="my-4">Edit Category</h3>

                <form action="{{ route('category.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input name="name" type="text" class="form-control" id="name"
                            value="{{ $category->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="dec" class="form-label">Description:</label>
                        <textarea name="dec" class="form-control" id="dec" rows="4" required>{{ $category->dec }}</textarea>
                    </div>

                    <div class="mb-3 form-check">
                        <input name="is_active" type="checkbox" class="form-check-input" id="is_active" value="1"
                            {{ $category->is_active == 1 ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label">Is Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>
@endsection
