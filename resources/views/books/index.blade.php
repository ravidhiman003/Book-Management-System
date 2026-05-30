@extends('layouts.app')
@section('title', 'Books List')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-book"></i> Books List</h2>
    <a href="{{ route('books.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg"></i> Add Book
    </a>
</div>

{{-- Search Form --}}
<form action="{{ route('books.index') }}" method="GET" class="mb-4">
    <div class="input-group" style="max-width: 400px;">
        <input type="text" name="search" class="form-control"
               placeholder="Title ya author se dhundho..."
               value="{{ request('search') }}">
        <button class="btn btn-dark" type="submit">
            <i class="bi bi-search"></i> Search
        </button>
        @if(request('search'))
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </div>
</form>

{{-- Books Table --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Published</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $index => $book)
                <tr>
                    <td>{{ $books->firstItem() + $index }}</td>
                    <td>
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                 width="45" height="60" style="object-fit:cover; border-radius:4px;">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                 style="width:45px;height:60px;border-radius:4px;font-size:20px;">
                                <i class="bi bi-book"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $book->title }}</td>
                    <td class="text-muted">{{ $book->author }}</td>
                    <td>₹{{ number_format($book->price, 2) }}</td>
                    <td>{{ $book->published_date }}</td>
                    <td>
                        {{-- Edit Button --}}
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Delete Button - Confirm ke baad delete hoga --}}
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Kya aap sure hain? Book delete ho jaayegi.')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-inbox" style="font-size:2rem;"></i>
                            <p class="mt-2">Koi book nahi mili.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-3 d-flex justify-content-between align-items-center">
    <small class="text-muted">
        Total: {{ $books->total() }} books
    </small>
    {{ $books->withQueryString()->links() }}
</div>

@endsection
