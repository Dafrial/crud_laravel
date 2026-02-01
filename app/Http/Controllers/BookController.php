<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('categories')->get();
        
        if (request()->ajax()) {
            return response()->json($books);
        }
        
        $categories = Category::all();
        return view('books.index', compact('books', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'authors' => 'required|string|max:255',
            'description' => 'nullable|string',
            'isbn' => 'nullable|string|max:50',
            'categories' => 'array',
        ]);

        $book = Book::create($request->only(['title', 'authors', 'description', 'isbn']));
        
        if ($request->has('categories')) {
            $book->categories()->sync($request->categories);
        }

        return response()->json([
            'success' => true,
            'message' => 'Book berhasil ditambahkan!',
            'data' => $book->load('categories')
        ]);
    }

    public function show(Book $book)
    {
        return response()->json($book->load('categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'authors' => 'required|string|max:255',
            'description' => 'nullable|string',
            'isbn' => 'nullable|string|max:50',
            'categories' => 'array',
        ]);

        $book->update($request->only(['title', 'authors', 'description', 'isbn']));
        $book->categories()->sync($request->categories ?? []);

        return response()->json([
            'success' => true,
            'message' => 'Book berhasil diupdate!',
            'data' => $book->load('categories')
        ]);
    }

    public function destroy(Book $book)
    {
        $book->categories()->detach();
        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book berhasil dihapus!'
        ]);
    }
}
