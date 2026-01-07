<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // Show all books
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    // Show create book form (admin only)
    public function create()
    {
        if (session('role') !== 'admin') {
            return redirect()->route('books.index')->with('error', 'Unauthorized.');
        }
        return view('books.create');
    }

    // Store new book (admin only)
    public function store(Request $request)
    {
        if (session('role') !== 'admin') {
            return redirect()->route('books.index')->with('error', 'Unauthorized.');
        }

        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        Book::create($request->all());
        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    // Edit book (admin only)
    public function edit(Book $book)
    {
        if (session('role') !== 'admin') {
            return redirect()->route('books.index')->with('error', 'Unauthorized.');
        }
        return view('books.edit', compact('book'));
    }

    // Update book (admin only)
    public function update(Request $request, Book $book)
    {
        if (session('role') !== 'admin') {
            return redirect()->route('books.index')->with('error', 'Unauthorized.');
        }

        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $book->update($request->all());
        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    // Delete book (admin only)
    public function destroy(Book $book)
    {
        if (session('role') !== 'admin') {
            return redirect()->route('books.index')->with('error', 'Unauthorized.');
        }

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }

    // Add book to cart (users only)
    public function addToCart(Request $request, $id)
    {
        if (session('role') === 'admin') {
            return redirect()->route('books.index')->with('error', 'Admins cannot buy books.');
        }

        $book = Book::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "title" => $book->title,
                "price" => $book->price,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', $book->title.' added to cart!');
    }

    // Show cart (users only)
    public function showCart()
    {
        if (session('role') === 'admin') {
            return redirect()->route('books.index')->with('error', 'Admins do not have a cart.');
        }

        $cart = session()->get('cart', []);
        return view('books.cart', compact('cart'));
    }

    // Checkout (users only)
    public function checkout()
    {
        if (session('role') === 'admin') {
            return redirect()->route('books.index')->with('error', 'Admins cannot checkout.');
        }

        session()->forget('cart');
        return redirect()->route('books.index')->with('success', 'Checkout complete! Thank you for your purchase.');
    }
}
