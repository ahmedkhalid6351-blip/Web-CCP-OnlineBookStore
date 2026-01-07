@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- Admin Add Book --}}
    @if(session('role') === 'admin')
        <a href="{{ route('books.create') }}" class="btn btn-gradient mb-3">
            <i class="bi bi-plus-circle"></i> Add Book
        </a>
    @endif

    {{-- View Cart Button for users --}}
    @if(session('role') !== 'admin')
        <a href="{{ route('cart.show') }}" class="btn btn-success mb-3">
            <i class="bi bi-cart"></i> View Cart
        </a>
    @endif

    <div class="row g-4">
        @forelse($books as $book)
        <div class="col-md-3">
            <div class="book-card">
                <img src="{{ $book->image ?? 'https://via.placeholder.com/200x250?text=Book+Cover' }}" alt="{{ $book->title }}">
                <div class="book-card-body">
                    <h5>{{ $book->title }}</h5>
                    <p>{{ $book->author }}</p>
                    <p>$ {{ $book->price }} | Stock: {{ $book->stock }}</p>

                    {{-- Admin buttons --}}
                    @if(session('role') === 'admin')
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    @endif

                    {{-- Add to Cart for users --}}
                    @if(session('role') !== 'admin')
                        @if($book->stock > 0)
                        <form action="{{ route('cart.add', $book->id) }}" method="POST" style="display:inline-block; margin-top: 5px;">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" max="{{ $book->stock }}" style="width:60px; margin-right:5px;">
                            <button class="btn btn-success btn-sm">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                        @else
                            <button class="btn btn-secondary btn-sm" disabled>Out of Stock</button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">No books found.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
