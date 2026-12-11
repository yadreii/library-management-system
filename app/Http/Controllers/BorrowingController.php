<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnBorrowingRequest;
use App\Http\Requests\StoreBorrowingRequest;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $status = request('status');
        $search = request('search');

        $borrowings = Borrowing::with(['book', 'member'])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('member', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('member_number', 'like', "%{$search}%");
                    })->orWhereHas('book', function ($query) use ($search) {
                        $query->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status === 'borrowed', fn ($query) => $query->borrowed())
            ->when($status === 'returned', fn ($query) => $query->returned())
            ->when($status === 'overdue', fn ($query) => $query->overdue())
            ->latest('borrowed_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function memberSuggestions(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));

        $like = "%{$term}%";
        $members = Member::query()
            ->where('status', 'active')
            ->when($term !== '', function ($query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('member_number', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like);
            })
            ->orderBy('name')
            ->limit(8)
            ->get();

        return response()->json(['data' => $members->map(fn (Member $member) => [
            'id' => $member->id,
            'member_number' => $member->member_number,
            'name' => $member->name,
            'email' => $member->email,
            'phone' => $member->phone,
        ])->values()]);
    }

    public function bookSuggestions(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));

        $like = "%{$term}%";
        $books = Book::query()
            ->where('is_available', true)
            ->whereDoesntHave('borrowings', fn ($query) => $query->whereNull('returned_at'))
            ->when($term !== '', function ($query) use ($like) {
                $query->where('title', 'like', $like)
                    ->orWhere('author', 'like', $like);
            })
            ->orderBy('title')
            ->limit(8)
            ->get();

        return response()->json(['data' => $books->map(fn (Book $book) => [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'cover_url' => $book->cover_url,
            'is_available' => $book->is_available,
        ])->values()]);
    }

    public function create()
    {
        $hasBooks = Book::where('is_available', true)
            ->whereDoesntHave('borrowings', fn ($query) => $query->whereNull('returned_at'))
            ->exists();
        $hasMembers = Member::where('status', 'active')->exists();
        $selectedMember = old('member_id') ? Member::find(old('member_id')) : null;
        $selectedBook = old('book_id') ? Book::find(old('book_id')) : null;

        return view('borrowings.create', compact('hasBooks', 'hasMembers', 'selectedMember', 'selectedBook'));
    }

    public function store(StoreBorrowingRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request): void {
            $member = Member::whereKey($data['member_id'])->lockForUpdate()->firstOrFail();
            if (! $member->isActive()) {
                throw ValidationException::withMessages([
                    'member_id' => 'Only active members can borrow books.',
                ]);
            }

            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();
            if (! $book->is_available || $book->borrowings()->whereNull('returned_at')->exists()) {
                throw ValidationException::withMessages([
                    'book_id' => 'This book is currently unavailable.',
                ]);
            }

            Borrowing::create([
                ...$data,
                'issued_by' => $request->user()->id,
            ]);

            $book->update(['is_available' => false]);
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book issued successfully.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'member', 'issuer', 'returner']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(ReturnBorrowingRequest $request, Borrowing $borrowing)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, $borrowing): void {
            $lockedBorrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBorrowing->returned_at !== null) {
                throw ValidationException::withMessages([
                    'returned_at' => 'This transaction has already been returned.',
                ]);
            }

            if ($data['returned_at'] < $lockedBorrowing->borrowed_at->format('Y-m-d')) {
                throw ValidationException::withMessages([
                    'returned_at' => 'The return date cannot be earlier than the borrow date.',
                ]);
            }

            $book = Book::whereKey($lockedBorrowing->book_id)->lockForUpdate()->firstOrFail();

            $lockedBorrowing->update([
                'returned_at' => $data['returned_at'],
                'returned_by' => $request->user()->id,
            ]);

            $book->update(['is_available' => true]);
        });

        return redirect()->route('borrowings.show', $borrowing)
            ->with('success', 'Book returned successfully.');
    }
}

