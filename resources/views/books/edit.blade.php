@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card mx-auto shadow-lg" style="max-width: 700px; border-radius: 20px;">
        <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(135deg, #6a11cb, #2575fc); font-size: 1.5rem;">
            <i class="bi bi-pencil-square"></i> Edit Book
        </div>
        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('books.update', $book->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Book Title</label>
                    <input type="text" name="title" class="form-control form-control-lg shadow-sm" value="{{ old('title', $book->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Author</label>
                    <input type="text" name="author" class="form-control form-control-lg shadow-sm" value="{{ old('author', $book->author) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Price ($)</label>
                    <input type="number" step="0.01" name="price" class="form-control form-control-lg shadow-sm" value="{{ old('price', $book->price) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stock</label>
                    <input type="number" name="stock" class="form-control form-control-lg shadow-sm" value="{{ old('stock', $book->stock) }}" required>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="submit" class="btn btn-gradient btn-lg">
                        <i class="bi bi-check-circle"></i> Update Book
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
