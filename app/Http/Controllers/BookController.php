<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function order()
    {
        $books = Book::where('quantity', '<=', 0)->paginate(5);
        return view('books/order', [
            'books' => $books,
            'title' => 'Books to Order'
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::paginate(5);
        return view('books/index', [
            'books' => $books,
            'title' => 'Books List'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = Author::all();
        return view('books/create', ['title' => 'Create a Book', 'authors' => $authors]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookRequest $request)
    {
        $request->flash(); // Pour garder les données en cas d'erreur de validation

        $data = $request->validated();
        $book = new Book($data);
        $book->save();
        
        // https://stackoverflow.com/a/37376202
        return redirect()->route('books.index')->with('message', 'Book created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
        return view('books/show', [
            'book' => $book,
            'title' => 'Book Details'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        $authors = Author::all();
        return view('books/edit', [
            'book' => $book,
            'title' => 'Book Edit',
            'authors' => $authors
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BookRequest $request, string $id)
    {
        $request->flash(); // Pour garder les données en cas d'erreur de validation

        $book = Book::findOrFail($id);
        $data = $request->validated();
        $book->fill($data);
        $book->save();
        // https://stackoverflow.com/a/37376202
        return redirect()->route('books.index')->with('message', 'Book updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Book::destroy($id);
        
        // https://stackoverflow.com/a/37376202
        return redirect()->route('books.index')->with('message', 'Book destroyed');
    }
}
