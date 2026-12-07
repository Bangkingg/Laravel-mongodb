<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Menampilkan seluruh buku
    public function index()
    {
        $books = Book::orderBy('created_at', 'desc')->get();

        $categories = Category::all()->keyBy(
            fn ($category) => (string) $category->_id
        );

        return view('books.index', compact('books', 'categories'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        $categories = Category::all();

        return view('books.create', compact('categories'));
    }

    // Menyimpan buku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:2100',
            'kategori_id' => 'required|string',
            'deskripsi' => 'nullable|string',
        ]);

        Category::findOrFail($validated['kategori_id']);

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    // Menampilkan form edit buku
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);

        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    // Memperbarui buku
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:2100',
            'kategori_id' => 'required|string',
            'deskripsi' => 'nullable|string',
        ]);

        Category::findOrFail($validated['kategori_id']);

        $book = Book::findOrFail($id);

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    // Menghapus buku
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
