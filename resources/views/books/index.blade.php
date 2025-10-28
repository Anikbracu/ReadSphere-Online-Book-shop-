<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books - ReadSphere</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: box-shadow 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.2);
        }
        .card img {
            max-width: 150px;
            height: auto;
            border-radius: 4px;
            margin-bottom: 15px;
            object-fit: cover;
        }
        .card h2 {
            font-size: 1.25rem;
            margin: 0 0 10px 0;
            text-align: center;
        }
        .card p {
            margin: 5px 0;
            font-size: 0.9rem;
            color: #555;
            text-align: center;
        }
        .card-actions {
            margin-top: auto;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn {
            padding: 6px 12px;
            font-size: 0.9rem;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-info {
            background-color: #17a2b8;
            color: white;
        }
        .btn-info:hover {
            background-color: #117a8b;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #565e64;
        }
        form button.btn-secondary {
            border: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Books</h1>
        
        <div class="grid">
            @foreach($books as $book)
                <div class="card">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}">
                    <h2>{{ $book->title }}</h2>
                    <p>Author: {{ $book->author }}</p>
                    <p>Genre: {{ $book->genre }}</p>
                    <div class="card-actions">
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-primary">View Details</a>
                        <a href="{{ route('books.preview', $book->id) }}" class="btn btn-info">Preview</a>
                        <form action="{{ route('books.addToWishlist', $book->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary">Add to Wishlist</button>
                        </form>
                        
                    </div>
                </div>
            @endforeach
        </div>
        {{ $books->links() }} <!-- Pagination links -->
    </div>
</body>
</html>
