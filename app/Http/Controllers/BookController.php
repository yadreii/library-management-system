<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Models\Category;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books'));
    }

    public function suggestions(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));

        if ($term === '') {
            return response()->json(['data' => []]);
        }

        $like = "%{$term}%";
        $books = Book::query()
            ->where(function ($query) use ($like) {
                $query->where('title', 'like', $like)
                    ->orWhere('author', 'like', $like);
            })
            ->orderBy('title')
            ->limit(8)
            ->get();

        return response()->json([
            'data' => $books->map(fn (Book $book) => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'cover_url' => $book->cover_url,
                'is_available' => $book->is_available,
                'url' => route('books.show', $book),
            ])->values(),
        ]);
    }


    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }


    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        // Book::create($request->validated());
        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }


    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        $oldCover = $book->cover;
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $book->update($data);

        if ($request->hasFile('cover') && $oldCover && $oldCover !== $book->cover) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }


    public function destroy(Book $book)
    {
        if (Borrowing::where('book_id', $book->id)->exists()) {
            return back()->withErrors([
                'book' => 'This book cannot be deleted because it has borrowing transaction history.',
            ]);
        }

        $book->delete();
        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
