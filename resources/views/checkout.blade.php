@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">Your Cart</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-striped shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Book</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach(session('cart') as $id => $details)
                    @php
                        $subtotal = $details['price'] * $details['quantity'];
                        $total += $subtotal;
                    @endphp
                    <tr>
                        <td>{{ $details['title'] }}</td>
                        <td>{{ $details['author'] }}</td>
                        <td>$ {{ $details['price'] }}</td>
                        <td>{{ $details['quantity'] }}</td>
                        <td>$ {{ $subtotal }}</td>
                        <td>
                            {{-- Remove --}}
                            <form action="{{ route('cart.remove', $id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button class="btn btn-danger btn-sm">Remove</button>
                            </form>

                            {{-- Edit Quantity --}}
                            <form action="{{ route('cart.edit', $id) }}" method="POST" style="display:inline-block; margin-left:5px;">
                                @csrf
                                @method('PATCH')
                                <div class="d-inline-flex align-items-center">
                                    <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" 
                                           style="width: 70px;" class="form-control form-control-sm me-2">
                                    <button type="submit" class="btn btn-warning btn-sm">Update</button>
                                </div>
                            </form>
                        </td>
                    </tr> {{-- This was missing --}}
                @endforeach
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total:</td>
                    <td colspan="2" class="fw-bold">$ {{ $total }}</td>
                </tr>
            </tbody>
        </table>

        <form action="{{ route('cart.checkout') }}" method="POST" class="text-end">
            @csrf
            <button class="btn btn-gradient btn-lg">
                <i class="bi bi-bag-check"></i> Checkout
            </button>
        </form>

    @else
        <div class="alert alert-info text-center">Your cart is empty.</div>
        <div class="text-center">
            <a href="{{ route('books.index') }}" class="btn btn-gradient">Browse Books</a>
        </div>
    @endif
</div>

<style>
    .btn-gradient {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        font-weight: 600;
        transition: 0.3s;
        border-radius: 50px;
    }
    .btn-gradient:hover {
        background: linear-gradient(135deg, #2575fc, #6a11cb);
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
</style>
@endsection