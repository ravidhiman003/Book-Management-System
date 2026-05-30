@extends('layouts.app')
@section('title', 'Edit Book')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Book</h5>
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

                {{-- PUT method HTML forms mein nahi hota, @method('PUT') use karo --}}
                <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Current cover image dikhao --}}
                    @if($book->cover_image)
                        <div class="mb-3">
                            <label class="form-label">Current Cover</label><br>
                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                 height="80" style="border-radius:6px;">
                            <small class="text-muted d-block mt-1">Nai image upload karoge toh replace ho jaayegi</small>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $book->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Author <span class="text-danger">*</span></label>
                        <input type="text" name="author" class="form-control"
                               value="{{ old('author', $book->author) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control"
                                   value="{{ old('price', $book->price) }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Published Date <span class="text-danger">*</span></label>
                            <input type="date" name="published_date" class="form-control"
                                   value="{{ old('published_date', $book->published_date) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Cover Image <span class="text-muted">(Optional)</span></label>
                        <input type="file" name="cover_image" class="form-control" accept="image/*">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-check-lg"></i> Update Book
                        </button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
