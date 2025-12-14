<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * GET /api/books
     * Pagination + Search + Filter
     */
    public function index(Request $request)
    {
        $query = Book::with('category');

        // 🔍 Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 🗂️ Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 📄 Pagination
        $books = $query->paginate(10);

        return response()->json($books);
    }

    /**
     * POST /api/books
     */
    public function store(StoreBookRequest $request)
    {
        $book = Book::create($request->validated());

        return response()->json($book, 201);
    }

    /**
     * GET /api/books/{book}
     */
    public function show(Book $book)
    {
        return response()->json(
            $book->load('category')
        );
    }

    /**
     * PUT /api/books/{book}
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return response()->json($book);
    }

    /**
     * DELETE /api/books/{book}
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json(null, 204);
    }
}
