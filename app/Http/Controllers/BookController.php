<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book; 

class BookController extends Controller
{
    // Menampilkan daftar buku 
    public function index() 
    {
          $books = Book::all(); 
        return view('books.index', compact('books')); 
    } 
 
    // Menampilkan form untuk membuat buku baru 
    public function create() 
    { 
        return view('books.create'); 
    } 
 
    // Menyimpan buku baru ke dalam database 
    public function store(Request $request) 
    { 
        $request->validate([ 
            'title' => 'required|max:255', 
            'author' => 'required|max:255', 
            'year' => 'required|integer', 
            'description' => 'required', 
        ]); 
 
        Book::create($request->all()); 
 
        return redirect()->route('books.index')->with('success', 'Buku berhasil 
ditambahkan!'); 
    } 
 
    // Menampilkan form untuk mengedit buku 
    public function edit(Book $book) 
    { 
        return view('books.edit', compact('book')); 
    } 
 
    // Mengupdate data buku 
    public function update(Request $request, Book $book) 
    { 
        $request->validate([
              'title' => 'required|max:255', 
            'author' => 'required|max:255', 
            'year' => 'required|integer', 
            'description' => 'required', 
        ]); 
 
        $book->update($request->all()); 
 
        return redirect()->route('books.index')->with('success', 'Buku berhasil 
diupdate!'); 
    } 
 
    // Menghapus buku 
    public function destroy(Book $book) 
    { 
        $book->delete(); 
 
        return redirect()->route('books.index')->with('success', 'Buku berhasil 
dihapus!'); 
    } 
}

