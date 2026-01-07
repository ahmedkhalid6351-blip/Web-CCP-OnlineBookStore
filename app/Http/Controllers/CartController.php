<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class CartController extends Controller
{
    // Show cart page
    public function show()
    {
        $cart = session('cart', []);
        return view('cart', compact('cart'));
    }

    // Add a book to cart
    public function add(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $quantity = max(1, (int)$request->quantity); // ensure at least 1

        if ($quantity > $book->stock) {
            return redirect()->back()->with('error', "Only {$book->stock} books in stock.");
        }

        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $newQuantity = $cart[$id]['quantity'] + $quantity;
            if ($newQuantity > $book->stock) {
                return redirect()->back()->with('error', "Cannot add more than {$book->stock} books.");
            }
            $cart[$id]['quantity'] = $newQuantity;
        } else {
            $cart[$id] = [
                'title' => $book->title,
                'author' => $book->author,
                'price' => $book->price,
                'quantity' => $quantity
            ];
        }

        session(['cart' => $cart]);
        return redirect()->back()->with('success', 'Book added to cart!');
    }

    // Remove a book from cart
    public function remove($id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', 'Book removed from cart.');
    }

    // Checkout – updates stock and shows summary
    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        $total = 0;
        foreach ($cart as $id => $item) {
            $book = Book::find($id);
            if ($book) {
                // Update stock
                $book->stock = max($book->stock - $item['quantity'], 0);
                $book->save();
            }

            // Calculate total
            $total += $item['price'] * $item['quantity'];
        }

        // Clear cart session
        session()->forget('cart');

        // Pass cart and total to checkout summary view
        return view('checkout', ['cart' => $cart, 'total' => $total]);
    }
    public function edit(Request $request, $id)
{
    $cart = session('cart', []);
    $book = Book::findOrFail($id);
    $quantity = max(1, (int)$request->quantity);

    if ($quantity > $book->stock) {
        return redirect()->back()->with('error', "Only {$book->stock} books in stock.");
    }

    if (isset($cart[$id])) {
        $cart[$id]['quantity'] = $quantity;
        session(['cart' => $cart]);
    }

    return redirect()->back()->with('success', 'Cart updated!');
}
}
