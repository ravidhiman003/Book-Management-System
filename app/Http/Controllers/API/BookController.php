<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    // =====================================================
    // GET /api/books?search=harry&page=1
    // Saari books laata hai - search aur pagination ke saath
    // =====================================================
    public function index(Request $request)
    {
        // Book::active() - sirf woh books jo delete nahi hui (_deleted = 0)
        $query = Book::active();

        // Agar search parameter aaya hai toh title ya author mein dhundho
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', '%' . $search . '%')
                  ->orWhere('author', 'LIKE', '%' . $search . '%');
            });
        }

        // Pagination - ek page mein kitni books (default 10)
        $perPage = $request->get('per_page', 10);
        $books   = $query->orderBy('id', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $books->items(),  // Books ka data
            'meta'    => [
                'total'        => $books->total(),        // Total books count
                'per_page'     => $books->perPage(),
                'current_page' => $books->currentPage(),
                'last_page'    => $books->lastPage(),
            ],
        ]);
    }

    // =====================================================
    // POST /api/books
    // Nayi book add karta hai
    // =====================================================
    public function store(Request $request)
    {
        // Validation - sab fields sahi hain ya nahi
        $validator = Validator::make($request->all(), [
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB image
            'price'          => 'required|numeric|min:0',
            'published_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Text fields save karo
        $data = [
            'title'          => $request->title,
            'author'         => $request->author,
            'price'          => $request->price,
            'published_date' => $request->published_date,
        ];

        // Agar cover image upload ki hai toh save karo
        if ($request->hasFile('cover_image')) {
            // Image ko storage/app/public/covers mein save karo
            $data['cover_image'] = $request->file('cover_image')
                                           ->store('covers', 'public');
        }

        // Database mein save karo
        $book = Book::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Book added successfully.',
            'data'    => $book,
        ], 201);
    }

    // =====================================================
    // GET /api/books/{id}
    // Ek specific book laata hai ID se
    // =====================================================
    public function show($id)
    {
        // Find karo jo delete nahi hui
        $book = Book::active()->find($id);

        // Nahi mili toh 404 error
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $book,
        ]);
    }

    // =====================================================
    // PUT /api/books/{id}
    // Book update karta hai
    // =====================================================
    public function update(Request $request, $id)
    {
        // Pehle book dhundho
        $book = Book::active()->find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        // Validation (sometimes = sirf update hone wale fields validate hoga)
        $validator = Validator::make($request->all(), [
            'title'          => 'sometimes|required|string|max:255',
            'author'         => 'sometimes|required|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'price'          => 'sometimes|required|numeric|min:0',
            'published_date' => 'sometimes|required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Sirf woh fields update karo jo request mein aaye hain
        $data = $request->only(['title', 'author', 'price', 'published_date']);

        // Nai image upload hui toh replace karo
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                                           ->store('covers', 'public');
        }

        $book->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully.',
            'data'    => $book->fresh(), // Fresh data database se laao
        ]);
    }

    // =====================================================
    // DELETE /api/books/{id}
    // Book ko SOFT DELETE karta hai (actually delete nahi karta)
    // _deleted = 1 kar deta hai
    // =====================================================
    public function destroy($id)
    {
        $book = Book::active()->find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        // Actual delete nahi, sirf _deleted = 1 karo
        $book->update(['_deleted' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully.',
        ]);
    }
}
