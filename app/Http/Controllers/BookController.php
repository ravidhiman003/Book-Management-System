<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

// Yeh controller WEB pages ke liye hai (Blade views)
class BookController extends Controller
{
    // Books list page
    public function index(Request $request)
    {
        $query = Book::active();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', '%' . $search . '%')
                  ->orWhere('author', 'LIKE', '%' . $search . '%');
            });
        }

        $books = $query->orderBy('id', 'desc')->paginate(10);

        return view('books.index', compact('books'));
    }

    // Add book form dikhao
    public function create()
    {
        return view('books.create');
    }

    // Form submit hone par book save karo
    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'price'          => 'required|numeric|min:0',
            'published_date' => 'required|date',
        ]);

        $data = $request->only(['title', 'author', 'price', 'published_date']);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    // Edit form dikhao
    public function edit(Book $book)
    {
        abort_if($book->_deleted, 404);
        return view('books.edit', compact('book'));
    }

    // Edit form submit hone par update karo
    public function update(Request $request, Book $book)
    {
        abort_if($book->_deleted, 404);

        $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'price'          => 'required|numeric|min:0',
            'published_date' => 'required|date',
        ]);

        $data = $request->only(['title', 'author', 'price', 'published_date']);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    // Soft delete
    public function destroy(Book $book)
    {
        $book->update(['_deleted' => 1]);
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}
