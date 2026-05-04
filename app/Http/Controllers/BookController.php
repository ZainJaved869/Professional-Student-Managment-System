<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $book = new Book();
        $book->title = $request->title;
        $book->author = $request->author;
        $book->isbn = $request->isbn;
        $book->publisher = $request->publisher;
        $book->published_year = $request->published_year;
        $book->edition = $request->edition;
        $book->quantity = $request->quantity;
        $book->status = $request->status;
        $book->category = $request->category;
        $book->description = $request->description;
        $book->save();

        return redirect()->route('books.index');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $book->title = $request->title;
        $book->author = $request->author;
        $book->isbn = $request->isbn;
        $book->publisher = $request->publisher;
        $book->published_year = $request->published_year;
        $book->edition = $request->edition;
        $book->quantity = $request->quantity;
        $book->status = $request->status;
        $book->category = $request->category;
        $book->description = $request->description;
        $book->save();

        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index');
    }
}
