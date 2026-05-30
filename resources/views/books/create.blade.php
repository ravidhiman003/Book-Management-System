@extends('layouts.app')
@section('title', 'Add Book')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Book</h5>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- enctype multipart - file upload ke liye zaroori --}}
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title') }}" placeholder="Book ka naam" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Author <span class="text-danger">*</span></label>
                        <input type="text" name="author" class="form-control"
                               value="{{ old('author') }}" placeholder="Likhne wale ka naam" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control"
                                   value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Published Date <span class="text-danger">*</span></label>
                            <input type="date" name="published_date" class="form-control"
                                   value="{{ old('published_date') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Cover Image <span class="text-muted">(Optional)</span></label>
                        <input type="file" name="cover_image" class="form-control" accept="image/*">
                        <small class="text-muted">JPG, PNG - Max 2MB</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-check-lg"></i> Save Book
                        </button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
