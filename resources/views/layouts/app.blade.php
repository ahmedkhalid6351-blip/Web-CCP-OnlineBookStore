<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Book Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 0;
        color: #333;
    }
    .navbar {
        background-color: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 1rem 2rem;
    }
    .navbar-brand { font-weight: 700; font-size: 1.6rem; color: #5a2d82 !important; }
    .nav-link { color: #555 !important; font-weight: 500; transition: 0.3s; }
    .nav-link:hover { color: #5a2d82 !important; }
    .hero {
        background: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1350&q=80') no-repeat center center;
        background-size: cover;
        color: #fff;
        text-align: center;
        padding: 120px 20px 80px;
    }
    .hero h1 { font-size: 3rem; font-weight: 800; margin-bottom: 20px; text-shadow: 2px 2px 10px rgba(0,0,0,0.4); }
    .hero p { font-size: 1.2rem; margin-bottom: 30px; text-shadow: 1px 1px 8px rgba(0,0,0,0.4); }
    .btn-hero { background: #5a2d82; color: #fff; font-weight: 600; padding: 12px 30px; border-radius: 50px; transition: 0.3s; }
    .btn-hero:hover { background: #7b3cb2; transform: scale(1.05); }
    .book-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: 0.3s;
    }
    .book-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
    .book-card img { width: 100%; height: 220px; object-fit: cover; }
    .book-card-body { padding: 20px; text-align: center; }
    .book-card-body h5 { font-weight: 600; margin-bottom: 10px; color: #5a2d82; }
    .book-card-body p { font-size: 0.9rem; color: #777; margin-bottom: 15px; }
    .book-card-body .btn { font-size: 0.9rem; padding: 8px 18px; }
    footer { text-align: center; padding: 25px 10px; background: #5a2d82; color: #fff; margin-top: 50px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="{{ route('books.index') }}">BookStore</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navmenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('books.index') }}"><i class="bi bi-house"></i> Home</a>
                </li>

                {{-- Only admin sees Add Book --}}
                @if(session('role') === 'admin')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('books.create') }}"><i class="bi bi-plus-circle"></i> Add Book</a>
                    </li>
                @endif

                {{-- Logout button for admin or logged-in user --}}
                @if(auth()->check() || session('role') === 'admin')
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-danger ms-2">Logout</button>
                        </form>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <h1>Discover Your Next Favorite Book</h1>
    <p>Explore a wide range of books, authors, and genres. Find the perfect read for you!</p>
    <a href="{{ route('books.index') }}" class="btn btn-hero">Browse Books</a>
</section>

<div class="container my-5">
    @yield('content')
</div>

<footer>
    &copy; 2026 Online Book Store. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
