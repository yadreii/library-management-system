<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::where('is_available', true)->count(),
            'borrowed_books' => Borrowing::active()->count(),
            'overdue_books' => Borrowing::overdue()->count(),
            'total_members' => Member::count(),
            'active_members' => Member::where('status', 'active')->count(),
            'inactive_members' => Member::where('status', 'inactive')->count(),
            'returned_books' => Borrowing::returned()->count(),
        ];

        $start = now()->startOfMonth()->subMonths(11);
        $monthKeys = collect(range(0, 11))->map(fn (int $offset) => $start->copy()->addMonths($offset)->format('Y-m'));
        $monthlyCounts = Borrowing::whereBetween('borrowed_at', [$start->copy()->startOfMonth(), now()->endOfMonth()])
            ->get(['borrowed_at'])
            ->groupBy(fn (Borrowing $borrowing) => $borrowing->borrowed_at->format('Y-m'))
            ->map->count();

        $monthlyLabels = $monthKeys->map(fn (string $month) => Carbon::createFromFormat('Y-m', $month)->format('M Y'));
        $monthlyValues = $monthKeys->map(fn (string $month) => $monthlyCounts->get($month, 0));

        $recentBorrowings = Borrowing::with(['book', 'member'])->latest('borrowed_at')->latest('id')->limit(8)->get();
        $overdueBorrowings = Borrowing::with(['book', 'member'])->overdue()->orderBy('due_at')->orderBy('id')->limit(8)->get();
        $mostBorrowedBooks = Book::withCount('borrowings')->whereHas('borrowings')->orderByDesc('borrowings_count')->orderBy('title')->limit(5)->get();

        return view('dashboard.index', compact('stats', 'monthlyLabels', 'monthlyValues', 'recentBorrowings', 'overdueBorrowings', 'mostBorrowedBooks') + [
            'monthlyMax' => max(1, $monthlyValues->max()),
        ]);
    }
}
